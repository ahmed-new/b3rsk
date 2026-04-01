<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',  // إذا لديك هذا الحقل
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

      public function hasAnyRole($role)
    {
        return $this->role === $role;
    }
    public function users()
{
    return $this->hasMany(User::class, 'account_manager_id');
}
// Relations
public function createdNotes()
{
    return $this->hasMany(UserNote::class, 'created_by');
}

    public static function superAdmins()
    {
        return static::whereRaw('TRIM(LOWER(role)) = ?', ['super admin'])->get();
    }
}
