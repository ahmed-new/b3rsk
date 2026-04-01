<?php

namespace App\Exports;

use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings; // أضف هذا

class UserGrowthExport implements FromCollection, WithHeadings
{
    protected $start;
    protected $end;

    public function __construct($start, $end)
    {
        $this->start = Carbon::parse($start);
        $this->end = Carbon::parse($end);
    }

    public function collection()
{
    return User::selectRaw('
            DATE(created_at) as date,
            COUNT(*) as total,
            SUM(role = "male") as male,
            SUM(role = "female" AND mediator_id IS NULL) as female,
            SUM(role = "mediator") as mediator,
            SUM(role = "female" AND mediator_id IS NOT NULL) as female_under_mediator
        ')
        ->whereBetween('created_at', [$this->start, $this->end])
        ->groupBy('date')
        ->orderBy('date')
        ->get();
}
 public function headings(): array
    {
        return [
            'التاريخ',
            'إجمالي المستخدمين',
            'عدد الرجال',
            'عدد النساء',
            'عدد الوسطاء',
            'عدد النساء تحت إشراف وسيط',
        ];
    }
}
