<?php
namespace App\Http\Controllers;
use App\Models\{Alert,AuditLog,ImportComparison,LoginAttempt,Report};
use App\Services\{DataIntegrity,DataValidation};
use Illuminate\Http\Request;
class ReportController extends Controller {
    public function index() { return view('reports.index', ['history' => Report::latest()->take(15)->get()]); }

    private function build(string $period): array {
        $from = match ($period) { 'daily' => now()->subDay(), 'weekly' => now()->subWeek(), default => now()->subMonth() };
        $rows = [['Period', 'Range', ucfirst($period) . ', since ' . $from->format('Y-m-d H:i')]];
        $l = fn ($ok) => LoginAttempt::where('success', $ok)->where('created_at', '>=', $from)->count();
        $rows[] = ['Logins', 'Successful', $l(true)]; $rows[] = ['Logins', 'Failed', $l(false)];
        $rows[] = ['Logins', 'Marked suspicious', LoginAttempt::where('suspicious', true)->where('created_at', '>=', $from)->count()];
        foreach (LoginAttempt::where('success', false)->where('created_at', '>=', $from)->selectRaw('ip, count(*) as n')->groupBy('ip')->orderByDesc('n')->take(5)->get() as $x)
            $rows[] = ['Top failed-login IPs', $x->ip, $x->n];
        $rows[] = ['Security events', 'All alerts', Alert::where('created_at', '>=', $from)->count()];
        foreach (Alert::where('created_at', '>=', $from)->selectRaw('type, sum(occurrences) as n')->groupBy('type')->get() as $x) $rows[] = ['Security events', $x->type, $x->n];
        $rows[] = ['Activity', 'Audit log entries', AuditLog::where('created_at', '>=', $from)->count()];
        $rows[] = ['Activity', 'File uploads compared', ImportComparison::where('created_at', '>=', $from)->count()];
        foreach (DataIntegrity::run() as [$label, , $data]) $rows[] = ['Cross-checking and consistency', $label, count($data)];
        $val = collect(DataValidation::scan());
        $rows[] = ['Data validation', 'Total errors', $val->count()];
        foreach ($val->groupBy('message') as $msg => $g) $rows[] = ['Data validation', $msg, $g->count()];
        return $rows;
    }
    private function render(Report $rep) {
        $name = "secureguard-{$rep->period}-" . $rep->created_at->format('Ymd-His');
        if ($rep->format === 'pdf') {
            if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) return back()->withErrors(['format' => 'PDF needs: composer require barryvdh/laravel-dompdf']);
            return \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', ['rows' => $rep->rows, 'rep' => $rep])->download("$name.pdf");
        }
        return response()->streamDownload(function () use ($rep) {
            $o = fopen('php://output', 'w'); fputcsv($o, ['Section', 'Metric', 'Value']);
            foreach ($rep->rows as $row) fputcsv($o, array_map([DataController::class, 'csvCell'], $row));
            fclose($o);
        }, "$name.csv", ['Content-Type' => 'text/csv']);
    }
    public function download(Request $r) {
        $d = $r->validate(['period' => 'required|in:daily,weekly,monthly', 'format' => 'required|in:csv,pdf']);
        $rep = Report::create(['user_id' => $r->user()->id, 'period' => $d['period'], 'format' => $d['format'], 'rows' => $this->build($d['period'])]);   // saved snapshot
        AuditLog::record('report_generated', null, null, ['period' => $d['period'], 'format' => $d['format']]);
        return $this->render($rep);
    }
    public function show(Report $report) { return $this->render($report); }
}
