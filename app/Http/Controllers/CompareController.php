<?php
namespace App\Http\Controllers;
use App\Models\{AuditLog,ImportComparison};
use App\Services\{SchemaGuard,TabularReader};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
class CompareController extends Controller {
    private function page($result = null) {
        return view('compare', ['result' => $result, 'map' => SchemaGuard::map(), 'history' => ImportComparison::latest()->take(10)->get()]);
    }
    public function form() { return $this->page(); }
    public function run(Request $r) {
        $r->validate(['file' => 'required|file|max:5120|extensions:csv,txt,xlsx', 'fkey' => 'required|string|max:60', 'fval' => 'required|string|max:60',
            'table' => 'required|string', 'tkey' => 'required|string', 'tval' => 'required|string']);
        if (!SchemaGuard::valid($r->table, $r->tkey) || !SchemaGuard::valid($r->table, $r->tval)) return back()->withErrors(['table' => 'Pick an existing table and columns.'])->withInput();
        $file = $r->file('file'); $ext = strtolower($file->getClientOriginalExtension());
        try { $rows = TabularReader::read($file->getRealPath(), $ext); }
        catch (\Throwable $e) { return back()->withErrors(['file' => 'Could not read the file: ' . $e->getMessage() . '.']); }
        $head = array_map(fn ($x) => strtolower(trim($x)), $rows[0] ?? []);
        $k = array_search(strtolower(trim($r->fkey)), $head, true); $v = array_search(strtolower(trim($r->fval)), $head, true);
        if ($k === false || $v === false) return back()->withErrors(['file' => 'Column not found in the file header. Header is: ' . implode(', ', $rows[0] ?? [])])->withInput();

        $file_map = []; $dups = []; $count = 0;
        foreach (array_slice($rows, 1) as $row) {
            $key = trim($row[$k] ?? ''); if ($key === '') continue; $count++;
            if (isset($file_map[$key])) $dups[$key] = ($dups[$key] ?? 1) + 1;
            $file_map[$key] = trim($row[$v] ?? '');
        }
        $db = [];
        foreach (DB::table($r->table)->select($r->tkey, $r->tval)->cursor() as $row) $db[(string) $row->{$r->tkey}] = (string) $row->{$r->tval};
        $res = ['new' => [], 'missing' => [], 'different' => [], 'duplicates' => $dups];
        foreach ($file_map as $key => $val) {
            if (!array_key_exists($key, $db)) $res['new'][] = [$key, $val];
            else { $same = (is_numeric($db[$key]) && is_numeric($val)) ? abs((float) $db[$key] - (float) $val) <= 0.001 : $db[$key] === $val; if (!$same) $res['different'][] = [$key, $db[$key], $val]; }
        }
        foreach ($db as $key => $val) if (!array_key_exists($key, $file_map)) $res['missing'][] = [$key, $val];

        $name = mb_substr(basename($file->getClientOriginalName()), 0, 120);
        ImportComparison::create(['user_id' => $r->user()->id, 'filename' => $name, 'target_table' => $r->table, 'key_column' => $r->tkey, 'value_column' => $r->tval,
            'rows_in_file' => $count, 'new_count' => count($res['new']), 'missing_count' => count($res['missing']), 'different_count' => count($res['different']), 'duplicate_count' => count($dups)]);
        AuditLog::record('file_upload', null, null, ['file' => $name, 'size_kb' => round($file->getSize() / 1024, 1), 'rows' => $count, 'compared_with' => "{$r->table}.{$r->tkey}"]);
        return $this->page($res);
    }
}
