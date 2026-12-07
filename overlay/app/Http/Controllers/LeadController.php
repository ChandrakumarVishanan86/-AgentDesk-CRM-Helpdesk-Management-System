<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ResolvesBusiness;

class LeadController extends Controller
{
    use ResolvesBusiness;

    public function index()
    {
        $b = $this->business();
        return view('leads.index', [
            'business' => $b,
            'leads' => $b->leads()->orderByDesc('created_at')->paginate(25),
        ]);
    }

    public function export()
    {
        $b = $this->business();

        return response()->streamDownload(function () use ($b) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM so Excel reads Tamil/Sinhala correctly
            fputcsv($out, ['Name', 'Email', 'Phone', 'Interested in', 'Captured']);
            foreach ($b->leads()->orderByDesc('created_at')->cursor() as $lead) {
                // Prefix risky cells so spreadsheets do not run them as formulas.
                $cells = array_map(
                    fn ($v) => (is_string($v) && preg_match('/^[=+\-@]/', $v)) ? "'" . $v : $v,
                    [$lead->name, $lead->email, $lead->phone, $lead->interest]
                );
                fputcsv($out, [...$cells, $lead->created_at->format('Y-m-d H:i')]);
            }
            fclose($out);
        }, 'leads-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
