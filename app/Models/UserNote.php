<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'note',
        'created_by',
        'is_blocked'
    ];

    protected $casts = [
        'is_blocked' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * العلاقة مع المستخدم
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * العلاقة مع الأدمن الذي أنشأ الملاحظة
     */
    public function creator()
    {
        return $this->belongsTo(Admin::class, 'created_by');
    }
}