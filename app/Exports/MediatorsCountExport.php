<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MediatorsCountExport implements FromCollection, WithHeadings
{
    protected $startDate, $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $count = User::where('role','mediator')
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->count();

        return collect([['عدد الوسطاء', $count]]);
    }

    public function headings(): array
    {
        return ['الوصف', 'العدد'];
    }
}
