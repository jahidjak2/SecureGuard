<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog,MonitoredFile};
use App\Services\{ConfigAudit,FileIntegrity};
use Illuminate\Http\Request;
class SecurityController extends Controller {
    public function files() { return view('files', ['files' => MonitoredFile::orderBy('path')->get()]); }
    public function addFile(Request $r) {
        $d = $r->validate(['path' => 'required|string|max:255']);
        $path = ltrim(str_replace('\\', '/', $d['path']), '/');
        if (!FileIntegrity::full($path)) return back()->withErrors(['path' => 'File not found inside project.']);
        MonitoredFile::firstOrCreate(['path' => $path]);
        return back()->with('ok', 'File added. Run a scan to create its baseline hash.');
    }
    public function scan() {
        $n = FileIntegrity::scan(); AuditLog::record('file_scan');
        return back()->with('ok', "Scan complete. Problems: $n");
    }
    public function baseline(MonitoredFile $monitoredFile) {
        $f = FileIntegrity::full($monitoredFile->path);
        abort_unless($f, 404);
        $monitoredFile->update(['hash' => hash_file('sha256', $f), 'status' => 'ok', 'last_checked_at' => now()]);
        AuditLog::record('file_baseline:' . $monitoredFile->path);
        return back()->with('ok', 'Baseline updated.');
    }
    public function configAudit() { return view('config-audit', ['checks' => ConfigAudit::run()]); }
}
