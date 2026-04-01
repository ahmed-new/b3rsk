<?php
namespace App\Exports;

use App\Models\User;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MediatorGrowthExport implements FromCollection, WithHeadings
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
        return User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->where('role', 'mediator')
            ->whereBetween('created_at', [$this->start, $this->end])
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    public function headings(): array
    {
        return [
            'التاريخ',
            'عدد الوسطاء الجدد',
        ];
    }
}
