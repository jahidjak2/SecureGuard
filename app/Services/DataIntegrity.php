<?php
namespace App\Services;
use App\Models\{Alert,DataCheckRule};
use Illuminate\Support\Facades\{DB,Schema};
/** Rule-driven cross-checking & consistency engine (rules live in data_check_rules) + declared foreign-key scan. */
class DataIntegrity {
    /** @return array<int,array{0:string,1:string,2:\Illuminate\Support\Collection}> label, severity, rows */
    public static function run(): array {
        $out = [];
        foreach (DataCheckRule::where('is_active', true)->orderBy('id')->get() as $r) {
            try { $out[] = [$r->name, $r->severity, self::evaluate($r)]; }
            catch (\Throwable $e) { $out[] = [$r->name . ' (rule could not run)', 'warning', collect([['problem' => 'A table or column in this rule no longer exists']])]; }
        }
        foreach (self::foreignKeys() as $x) $out[] = $x;
        return $out;
    }
    private static function evaluate(DataCheckRule $r) {
        foreach ([[$r->table_a, $r->column_a], [$r->table_b, $r->column_b]] as [$t, $c]) if ($t && !SchemaGuard::valid($t, $c)) throw new \RuntimeException('bad identifier');
        [$a, $ca, $b, $cb] = [$r->table_a, $r->column_a, $r->table_b, $r->column_b];
        $idA = Schema::hasColumn($a, 'id') ? ['c.id as id'] : [];
        switch ($r->type) {
            case 'orphan': case 'missing':
                return DB::table("$a as c")->leftJoin("$b as p", "p.$cb", '=', "c.$ca")->whereNull("p.$cb")->whereNotNull("c.$ca")
                    ->select(array_merge($idA, ["c.$ca as value"]))->limit(500)->get();
            case 'mismatch':
                if (!SchemaGuard::valid($a, $r->value_a) || !SchemaGuard::valid($b, $r->value_b)) throw new \RuntimeException('bad identifier');
                return DB::table("$a as c")->join("$b as p", "p.$cb", '=', "c.$ca")->whereColumn("c.{$r->value_a}", '!=', "p.{$r->value_b}")
                    ->select("c.$ca as key", "c.{$r->value_a} as value_in_a", "p.{$r->value_b} as value_in_b")->limit(500)->get();
            default:
                return DB::table($a)->select($ca . ' as value', DB::raw('count(*) as total'))->whereNotNull($ca)->groupBy($ca)->havingRaw('count(*) > 1')->limit(500)->get();
        }
    }
    private static function foreignKeys(): array {
        $res = [];
        try {
            foreach (array_column(Schema::getTables(), 'name') as $t) foreach (Schema::getForeignKeys($t) as $fk) {
                if (count($fk['columns']) !== 1) continue;
                [$c] = $fk['columns']; [$pc] = $fk['foreign_columns']; $pt = $fk['foreign_table'];
                $rows = DB::table("$t as c")->leftJoin("$pt as p", "p.$pc", '=', "c.$c")->whereNull("p.$pc")->whereNotNull("c.$c")->select("c.$c as value")->limit(500)->get();
                $res[] = ["Foreign key $t.$c → $pt.$pc", 'danger', $rows];
            }
        } catch (\Throwable $e) { /* driver without FK introspection */ }
        return $res;
    }
    /** Raise (de-duplicated) alerts for current findings. Returns issue count. */
    public static function raiseAlerts(): int {
        $n = 0;
        foreach (self::run() as [$label, $sev, $rows]) if (count($rows)) { $n += count($rows); Alert::raise('data_mismatch', "$label: " . count($rows) . ' record(s)', $sev); }
        $v = count(DataValidation::scan());
        if ($v) { $n += $v; Alert::raise('data_validation', "$v field validation error(s) in transactions", 'warning'); }
        return $n;
    }
}
