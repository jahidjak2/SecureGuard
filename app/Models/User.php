<?php
namespace App\Models;
use App\Models\Concerns\Auditable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
class User extends Authenticatable {
    use Notifiable, Auditable;
    protected $fillable = ['name', 'email', 'password', 'role', 'locked_until', 'is_active', 'must_change_password', 'password_changed_at'];
    protected $hidden = ['password', 'remember_token', 'two_factor_secret'];
    protected function casts(): array {
        return ['password' => 'hashed', 'locked_until' => 'datetime', 'password_changed_at' => 'datetime', 'is_active' => 'boolean',
                'must_change_password' => 'boolean', 'two_factor_secret' => 'encrypted', 'two_factor_enabled' => 'boolean'];
    }
}
