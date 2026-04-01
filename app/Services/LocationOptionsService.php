<?php

namespace App\Services;

class LocationOptionsService
{
    private array $locations = [
        'البحرين' => [
            'البحرين' => [
                'المنامة',
                'محافظة المحرق',
                'المحافظة الشمالية',
                'المحافظة الجنوبية',
            ],
        ],
        'السعودية' => [
            'الرياض' => [
                'الرياض',
                'الدرعية',
                'الخرج',
                'الدلم',
                'الأفلاج',
                'وادي الدواسر',
                'السليل',
                'القويعية',
                'الدوادمي',
                'عفيف',
                'المجمعة',
                'شقراء',
                'الزلفي',
                'الغاط',
                'حوطة بني تميم',
                'الحريق',
                'الرين',
                'المزاحمية',
                'رماح',
                'ثادق',
                'مرات',
            ],
            'مكة المكرمة' => [
                'مكة المكرمة',
                'جدة',
                'الطائف',
                'الليث',
                'القنفذة',
                'رابغ',
                'الجموم',
                'الخرمة',
                'رنية',
                'تربة',
                'خليص',
                'الكامل',
                'المويه',
                'بحرة',
                'ميسان',
                'العرضيات',
            ],
            'المدينة المنورة' => [
                'المدينة المنورة',
                'ينبع',
                'العلا',
                'مهد الذهب',
                'الحناكية',
                'العيص',
                'بدر',
                'خيبر',
                'وادي الفرع',
            ],
            'القصيم' => [
                'بريدة',
                'عنيزة',
                'الرس',
                'المذنب',
                'البكيرية',
                'البدائع',
                'الأسياح',
                'النبهانية',
                'عقلة الصقور',
                'ضرية',
                'العيون',
                'الخبراء',
                'رياض الخبراء',
            ],
            'الشرقية' => [
                'الدمام',
                'الأحساء',
                'الخبر',
                'حفر الباطن',
                'الخفجي',
                'النعيرية',
                'العديد',
                'قرية العليا',
                'الجبيل',
                'القطيف',
                'رأس تنورة',
                'بقيق',
            ],
            'عسير' => [
                'أبها',
                'خميس مشيط',
                'بيشة',
                'محايل عسير',
                'ظهران الجنوب',
                'النماص',
                'تثليث',
                'البرك',
                'رجال ألمع',
                'ترابة',
                'المجاردة',
                'بارق',
                'أحد رفيدة',
                'سراة عبيدة',
                'بلقرن',
                'تنومة',
            ],
            'تبوك' => [
                'تبوك',
                'تيماء',
                'ضباء',
                'الوجه',
                'حقل',
                'أملج',
                'البدع',
            ],
            'حائل' => [
                'حائل',
                'بقعاء',
                'الغزالة',
                'الشنان',
                'الحائط',
                'السليمي',
                'الشملي',
                'موقق',
                'تربة',
                'جبة',
            ],
            'الحدود الشمالية' => [
                'عرعر',
                'رفحاء',
                'طريف',
                'العويقيلة',
            ],
            'جازان' => [
                'جازان',
                'صبيا',
                'أبو عريش',
                'صامطة',
                'بيش',
                'الدرب',
                'العيدابي',
                'الداير',
                'العارضة',
                'ضمد',
                'فرسان',
                'الحرث',
                'هروب',
                'الريث',
                'أحد المسارحة',
                'فيفاء',
            ],
            'نجران' => [
                'نجران',
                'شرورة',
                'حبونا',
                'بدر الجنوب',
                'يدمة',
                'ثار',
                'خباش',
                'الخرخير',
                'الحصينية والمشعلية',
            ],
            'الباحة' => [
                'الباحة',
                'بلجرشي',
                'المندق',
                'المخواة',
                'قلوة',
                'العقيق',
                'القرى',
                'غامد الزناد',
                'الحجرة',
                'بني حسن',
                'الخشبة',
            ],
            'الجوف' => [
                'سكاكا',
                'القريات',
                'دومة الجندل',
                'طبرجل',
            ],
        ],
    ];

    public function getAll(): array
    {
        return $this->locations;
    }

    public function getRegionsForNationality($nationality): array
    {
        $country = $this->normalizeNationality($nationality);

        if (!isset($this->locations[$country])) {
            return [];
        }

        return array_values(array_keys($this->locations[$country]));
    }

    public function getCitiesForNationalityAndRegion($nationality, $region): array
    {
        $country = $this->normalizeNationality($nationality);

        if (!isset($this->locations[$country])) {
            return [];
        }

        $normalizedRegion = $this->normalizeRegion($region);

        foreach ($this->locations[$country] as $availableRegion => $cities) {
            if ($this->normalizeRegion($availableRegion) === $normalizedRegion) {
                return array_values($cities);
            }
        }

        return [];
    }

    public function normalizeNationality($nationality): string
    {
        $value = $this->normalizeText($nationality);

        if (in_array($value, ['سعودي', 'سعودية', 'السعودية'], true)) {
            return 'السعودية';
        }

        if (in_array($value, ['بحريني', 'بحرينية', 'البحرين'], true)) {
            return 'البحرين';
        }

        return $value;
    }

    public function normalizeRegion($region): string
    {
        $value = $this->normalizeText($region);

        $value = preg_replace('/^منطقة\s+/u', '', $value);
        $value = preg_replace('/^المنطقة\s+/u', '', $value);

        if ($value === 'الشرقية') {
            return 'الشرقية';
        }

        return $value;
    }

    private function normalizeText($value): string
    {
        $text = trim((string) ($value ?? ''));
        $text = str_replace(['أ', 'إ', 'آ'], 'ا', $text);

        return trim($text);
    }
}
