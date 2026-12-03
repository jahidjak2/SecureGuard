<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class LoginAttempt extends Model {
    protected $guarded = [];
    protected $casts = ['success' => 'boolean', 'suspicious' => 'boolean'];
    public function user() { return $this->belongsTo(User::class); }
}
