<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // إذا لا يوجد توقيتات created_at, updated_at في جدول settings
    public $timestamps = false;

    // الحقول المسموح بالكتابة الجماعية عليها
    protected $fillable = [
        'key',
        'value',
    ];

    // لتحويل القيم مثل النصوص البسيطة إلى نوع بيانات معين بشكل تلقائي
    protected $casts = [
        'value' => 'string', // يمكن تعديل نوع القيمة إذا لزم الأمر
    ];

    /**
     * استعلام للحصول على الإعداد حسب المفتاح
     */
    public static function getValue(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        return $setting ? $setting->value : $default;
    }
}
