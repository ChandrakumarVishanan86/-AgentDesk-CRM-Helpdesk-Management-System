<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesBusiness;
use App\Services\KnowledgeSearch;
use Illuminate\Http\Request;

class KnowledgeController extends Controller
{
    use ResolvesBusiness;

    public function index(Request $request)
    {
        $b = $this->business();
        $q = trim((string) $request->query('q', ''));

        $items = $b->knowledgeItems()
            ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w
                ->where('title', 'like', '%' . $q . '%')
                ->orWhere('body', 'like', '%' . $q . '%')))
            ->orderByDesc('updated_at')
            ->paginate(15)
            ->withQueryString();

        return view('knowledge.index', ['business' => $b, 'items' => $items, 'q' => $q]);
    }

    public function create(Request $request)
    {
        return view('knowledge.form', [
            'business' => $this->business(),
            'item' => null,
            'prefill' => trim((string) $request->query('question', '')),
        ]);
    }

    public function store(Request $request)
    {
        $b = $this->business();
        $b->knowledgeItems()->create($this->validated($request) + ['source' => 'manual']);
        return redirect()->route('knowledge.index')->with('status', 'Saved. The agent can use it right away.');
    }

    public function edit(int $id)
    {
        $b = $this->business();
        return view('knowledge.form', [
            'business' => $b,
            'item' => $b->knowledgeItems()->findOrFail($id),
            'prefill' => '',
        ]);
    }

    public function update(Request $request, int $id)
    {
        $item = $this->business()->knowledgeItems()->findOrFail($id);
        $item->update($this->validated($request));
        return redirect()->route('knowledge.index')->with('status', 'Changes saved.');
    }

    public function destroy(int $id)
    {
        $this->business()->knowledgeItems()->findOrFail($id)->delete();
        return redirect()->route('knowledge.index')->with('status', 'Entry deleted.');
    }

    public function import(Request $request, KnowledgeSearch $search)
    {
        $b = $this->business();
        $request->validate([
            'text' => ['nullable', 'string', 'max:60000'],
            'file' => ['nullable', 'file', 'mimes:txt,md,csv', 'max:1024'],
        ]);

        $text = (string) $request->input('text', '');
        $name = 'Imported note';
        if ($request->hasFile('file')) {
            $text = file_get_contents($request->file('file')->getRealPath());
            $name = pathinfo($request->file('file')->getClientOriginalName(), PATHINFO_FILENAME);
        }

        // Only keep valid UTF-8 text.
        $text = mb_convert_encoding($text, 'UTF-8', 'UTF-8');
        $chunks = $search->chunk($text, $name);

        if (!$chunks) {
            return back()->withErrors(['text' => 'Paste some text or choose a .txt, .md or .csv file.']);
        }

        foreach (array_slice($chunks, 0, 100) as $chunk) {
            $b->knowledgeItems()->create($chunk + ['source' => 'import']);
        }

        return redirect()->route('knowledge.index')
            ->with('status', count($chunks) . ' ' . (count($chunks) === 1 ? 'entry' : 'entries') . ' added from your upload.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:140'],
            'body' => ['required', 'string', 'max:8000'],
        ]);
    }
}
