<?php

namespace App\Services;

use App\Models\Business;

/**
 * Small, dependency-free keyword retrieval (TF-IDF flavoured) over a business's
 * knowledge items. Good enough for hundreds of FAQ entries; swap for embeddings later.
 */
class KnowledgeSearch
{
    private const STOP = [
        'the', 'a', 'an', 'and', 'or', 'of', 'to', 'in', 'on', 'for', 'is', 'are', 'was', 'were', 'be',
        'do', 'does', 'did', 'can', 'could', 'would', 'will', 'you', 'your', 'we', 'our', 'it', 'its',
        'i', 'me', 'my', 'how', 'what', 'when', 'where', 'who', 'which', 'with', 'at', 'by', 'from',
        'this', 'that', 'there', 'have', 'has', 'any', 'about', 'please', 'hi', 'hello', 'hey', 'thanks',
    ];

    public function tokens(string $text): array
    {
        $parts = preg_split('/[^\p{L}\p{N}]+/u', mb_strtolower($text), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $out = [];
        foreach ($parts as $p) {
            if (mb_strlen($p) < 2 || in_array($p, self::STOP, true)) {
                continue;
            }
            $out[] = $this->stem($p);
        }
        return $out;
    }

    private function stem(string $w): string
    {
        foreach (['ing', 'ed', 'es', 's'] as $suffix) {
            $cut = mb_strlen($suffix);
            if (mb_strlen($w) > $cut + 3 && str_ends_with($w, $suffix)) {
                $w = mb_substr($w, 0, -$cut);
                break;
            }
        }
        // close / closed / closes all become "clos"; price / prices become "pric".
        if (mb_strlen($w) > 4 && str_ends_with($w, 'e')) {
            $w = mb_substr($w, 0, -1);
        }
        return $w;
    }

    /**
     * @return array{hits: array<int, array{id:int,title:string,excerpt:string,body:string,score:float}>, confidence: float}
     */
    public function search(Business $business, string $query, int $limit = 4): array
    {
        $q = array_values(array_unique($this->tokens($query)));
        if (!$q) {
            return ['hits' => [], 'confidence' => 0.0];
        }

        $items = $business->knowledgeItems()->get();
        $n = max(1, $items->count());

        $docs = [];
        $df = [];
        foreach ($items as $item) {
            $titleTokens = $this->tokens($item->title);
            $bodyTokens = $this->tokens($item->body);
            $docs[$item->id] = [
                'title' => array_count_values($titleTokens),
                'body' => array_count_values($bodyTokens),
            ];
            foreach (array_unique(array_merge($titleTokens, $bodyTokens)) as $t) {
                $df[$t] = ($df[$t] ?? 0) + 1;
            }
        }

        $scored = [];
        foreach ($items as $item) {
            $d = $docs[$item->id];
            $score = 0.0;
            $matched = 0;
            foreach ($q as $t) {
                $tf = ($d['title'][$t] ?? 0) * 3 + ($d['body'][$t] ?? 0);
                if ($tf <= 0) {
                    continue;
                }
                $matched++;
                $idf = log(1 + ($n - ($df[$t] ?? 0) + 0.5) / (($df[$t] ?? 0) + 0.5));
                $score += $idf * (1 + log($tf));
            }
            if ($matched > 0) {
                $scored[] = ['item' => $item, 'score' => $score, 'coverage' => $matched / count($q)];
            }
        }

        usort($scored, fn ($a, $b) => $b['score'] <=> $a['score']);
        $top = array_slice($scored, 0, $limit);

        $hits = array_map(fn ($row) => [
            'id' => $row['item']->id,
            'title' => $row['item']->title,
            'excerpt' => $this->excerpt($row['item']->body, $q),
            'body' => $row['item']->body,
            'score' => round($row['score'], 3),
        ], $top);

        return [
            'hits' => $hits,
            'confidence' => $top ? round($top[0]['coverage'], 2) : 0.0,
        ];
    }

    /** Pick the sentence window that mentions the most query words. */
    private function excerpt(string $body, array $q): string
    {
        $sentences = preg_split('/(?<=[.!?\n])\s+/u', trim($body), -1, PREG_SPLIT_NO_EMPTY) ?: [$body];
        $best = 0;
        $bestScore = -1;
        foreach ($sentences as $i => $s) {
            $tokens = $this->tokens($s);
            $score = count(array_intersect($q, $tokens));
            if ($score > $bestScore) {
                $bestScore = $score;
                $best = $i;
            }
        }
        $text = $sentences[$best] ?? $body;
        if (isset($sentences[$best + 1]) && mb_strlen($text) < 140) {
            $text .= ' ' . $sentences[$best + 1];
        }
        return mb_strlen($text) > 320 ? mb_substr($text, 0, 317) . '...' : $text;
    }

    /**
     * Split a long document into knowledge-sized pieces (paragraph groups of ~900 chars).
     *
     * @return array<int, array{title:string, body:string}>
     */
    public function chunk(string $text, string $fallbackTitle = 'Imported note'): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", trim($text));
        if ($text === '') {
            return [];
        }
        $paragraphs = preg_split('/\n\s*\n/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $chunks = [];
        $current = '';
        foreach ($paragraphs as $p) {
            $p = trim($p);
            if ($current !== '' && mb_strlen($current) + mb_strlen($p) > 900) {
                $chunks[] = $current;
                $current = '';
            }
            $current .= ($current === '' ? '' : "\n\n") . $p;
        }
        if ($current !== '') {
            $chunks[] = $current;
        }

        $out = [];
        foreach ($chunks as $i => $chunk) {
            $firstLine = trim(strtok($chunk, "\n"));
            $title = ltrim($firstLine, "# \t");
            $title = mb_strlen($title) > 70 ? mb_substr($title, 0, 67) . '...' : $title;
            $out[] = [
                'title' => $title !== '' ? $title : $fallbackTitle . ' ' . ($i + 1),
                'body' => $chunk,
            ];
        }
        return $out;
    }
}
