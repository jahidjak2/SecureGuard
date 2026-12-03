<?php
namespace App\Services;
/** Reads .csv and .xlsx (first sheet) with no extra packages. Returns rows including the header row. */
class TabularReader {
    public static function read(string $path, string $ext): array { return $ext === 'xlsx' ? self::xlsx($path) : self::csv($path); }
    private static function csv(string $path): array {
        $rows = []; $h = fopen($path, 'r');
        while (($r = fgetcsv($h)) !== false) $rows[] = array_map(fn ($c) => trim((string) $c), $r);
        fclose($h); return $rows;
    }
    private static function xlsx(string $path): array {
        $zip = new \ZipArchive;
        if ($zip->open($path) !== true) throw new \RuntimeException('not a valid .xlsx file');
        foreach (['xl/worksheets/sheet1.xml', 'xl/sharedStrings.xml'] as $n) {
            $st = $zip->statName($n);
            if ($st && $st['size'] > 30 * 1024 * 1024) throw new \RuntimeException('spreadsheet is too large');   // zip-bomb guard
        }
        $shared = [];
        if (($x = $zip->getFromName('xl/sharedStrings.xml')) !== false && ($s = simplexml_load_string($x, 'SimpleXMLElement', LIBXML_NONET))) {
            foreach ($s->si as $si) { $t = ''; if (isset($si->t)) $t = (string) $si->t; else foreach ($si->r as $run) $t .= (string) $run->t; $shared[] = $t; }
        }
        $sheet = $zip->getFromName('xl/worksheets/sheet1.xml'); $zip->close();
        $ws = $sheet === false ? false : simplexml_load_string($sheet, 'SimpleXMLElement', LIBXML_NONET);
        if (!$ws) throw new \RuntimeException('first worksheet could not be read');
        $rows = [];
        foreach ($ws->sheetData->row as $row) {
            $cells = [];
            foreach ($row->c as $c) {
                preg_match('/^[A-Z]+/', (string) $c['r'], $m);
                $t = (string) $c['t']; $v = (string) $c->v;
                if ($t === 's') $v = $shared[(int) $v] ?? ''; elseif ($t === 'inlineStr') $v = (string) $c->is->t;
                $cells[self::col($m[0] ?? 'A')] = trim($v);
            }
            if ($cells) { $r = []; for ($i = 0; $i <= max(array_keys($cells)); $i++) $r[] = $cells[$i] ?? ''; $rows[] = $r; }
        }
        return $rows;
    }
    private static function col(string $l): int { $n = 0; foreach (str_split($l) as $ch) $n = $n * 26 + ord($ch) - 64; return $n - 1; }
}
