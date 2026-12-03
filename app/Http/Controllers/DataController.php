<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog,Transaction,User};
use App\Services\{DataIntegrity,DataValidation};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
class DataController extends Controller {
    public static function csvCell($c) { return preg_match('/^[=+\-@]/', (string) $c) ? "'" . $c : $c; }   // CSV-injection guard

    public function integrity() { return view('integrity', ['sections' => DataIntegrity::run()]); }
    public function runChecks() {
        $n = DataIntegrity::raiseAlerts(); Cache::forget('sg_dash_checks'); AuditLog::record('data_checks_run', null, null, ['issues' => $n]);
        return redirect('/integrity')->with('ok', $n ? "Checks finished. $n issue(s) found and alerted." : 'Checks finished. No issues found.');
    }
    public function export() {
        $rows = [];
        foreach (DataIntegrity::run() as [$label, $sev, $data]) foreach ($data as $row) $rows[] = ['Cross-check', $label, $sev, json_encode((array) $row)];
        foreach (DataValidation::scan() as $e) $rows[] = ['Validation', $e['message'], 'danger', json_encode($e)];
        AuditLog::record('inconsistency_report_downloaded');
        return response()->streamDownload(function () use ($rows) {
            $o = fopen('php://output', 'w'); fputcsv($o, ['Type', 'Check', 'Severity', 'Record']);
            foreach ($rows as $r) fputcsv($o, array_map([self::class, 'csvCell'], $r));
            fclose($o);
        }, 'inconsistency-report-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv']);
    }
    public function validation() {
        $errors = collect(DataValidation::scan());
        return view('validation', ['errors' => $errors, 'byMessage' => $errors->groupBy('message')->map->count()->sortDesc()]);
    }
    public function transactions() {
        return view('transactions', ['rows' => Transaction::orderBy('id')->paginate(15), 'users' => User::orderBy('name')->get(['id', 'name'])]);
    }
    public function storeTransaction(Request $r) {
        Transaction::create($r->validate(DataValidation::createRules(), DataValidation::messages()));   // bad data never gets stored
        Cache::forget('sg_dash_checks');
        return back()->with('ok', 'Transaction added.');
    }
    public function updateTransaction(Request $r, Transaction $transaction) {
        $transaction->update($r->validate(DataValidation::updateRules(), DataValidation::messages()));
        Cache::forget('sg_dash_checks');
        return back()->with('ok', 'Updated. The change is in the audit log.');
    }
}
