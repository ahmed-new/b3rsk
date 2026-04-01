<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactRequest extends Model
{
    use HasFactory;

    protected $table = 'contact_requests';

    protected $fillable = [
        'male_user_id',
        'female_user_id',
        'via_mediator',
        'mediator_id',
        'status',
    ];
public function womanUser()
{
    return $this->belongsTo(User::class, 'female_user_id');
}

    // علاقة طلب التواصل بالذكر المرسل
    public function maleUser()
    {
        return $this->belongsTo(User::class, 'male_user_id');
    }

    // علاقة طلب التواصل بالأنثى المستقبلة
    public function femaleUser()
    {
        return $this->belongsTo(User::class, 'female_user_id');
    }
public function female()
{
    return $this->belongsTo(User::class, 'female_user_id'); // تأكد من اسم العمود الصحيح
}

    // علاقة طلب التواصل بالوسيط (إذا كان موجود)
    public function mediator()
    {
        return $this->belongsTo(User::class, 'mediator_id');
    }







    
}
 