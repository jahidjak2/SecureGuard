<?php
namespace App\Http\Controllers;
use App\Models\DataCheckRule;
use App\Services\SchemaGuard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
class RuleController extends Controller {
    public function index() { return view('rules', ['rules' => DataCheckRule::orderBy('id')->get(), 'map' => SchemaGuard::map()]); }
    public function store(Request $r) {
        $d = $r->validate(['name' => 'required|string|max:120', 'type' => 'required|in:orphan,missing,mismatch,duplicate', 'severity' => 'required|in:warning,danger',
            'table_a' => 'required|string', 'column_a' => 'required|string', 'table_b' => 'nullable|string', 'column_b' => 'nullable|string',
            'value_a' => 'nullable|string', 'value_b' => 'nullable|string']);
        $needsB = in_array($d['type'], ['orphan', 'missing', 'mismatch']);
        $ok = SchemaGuard::valid($d['table_a'], $d['column_a'])
            && (!$needsB || SchemaGuard::valid($d['table_b'] ?? null, $d['column_b'] ?? null))
            && ($d['type'] !== 'mismatch' || (SchemaGuard::valid($d['table_a'], $d['value_a'] ?? null) && SchemaGuard::valid($d['table_b'] ?? null, $d['value_b'] ?? null)));
        if (!$ok) return back()->withErrors(['name' => 'Choose existing tables and columns for every field this rule type needs.'])->withInput();
        DataCheckRule::create($d); Cache::forget('sg_dash_checks');
        return back()->with('ok', 'Rule added.');
    }
    public function toggle(DataCheckRule $rule) { $rule->update(['is_active' => !$rule->is_active]); Cache::forget('sg_dash_checks'); return back(); }
    public function destroy(DataCheckRule $rule) { $rule->delete(); Cache::forget('sg_dash_checks'); return back()->with('ok', 'Rule removed.'); }
}
