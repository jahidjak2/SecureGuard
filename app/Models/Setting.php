<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
class Setting extends Model {
    protected $primaryKey = 'key'; public $incrementing = false; protected $keyType = 'string';
    protected $guarded = [];
    public static function get(string $k) {
        $all = Cache::rememberForever('sg_settings', fn () => static::pluck('value', 'key')->all());
        return $all[$k] ?? config("secureguard.$k");
    }
    public static function put(string $k, $v): void {
        static::updateOrCreate(['key' => $k], ['value' => $v]); Cache::forget('sg_settings');
    }
}
