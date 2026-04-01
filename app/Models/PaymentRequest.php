<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
     use HasFactory;

class PaymentRequest extends Model
{


    protected $fillable = [
        'user_id',        // إضافة هذا السطر
        'status',
        'requested_at',
        'responded_at',
        // أي أعمدة أخرى تحتاجها للتعيين الجماعي
    ];
    protected $dates = [
        'requested_at',
        'responded_at',
        'created_at',
        'updated_at'
    ];

    // أو باستخدام casts في Laravel 8+
    protected $casts = [
        'requested_at' => 'datetime',
        'responded_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
