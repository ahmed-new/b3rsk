<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class MediatorDetailsExport implements FromCollection, WithHeadings
{
    protected $startDate, $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return User::where('role','mediator')
            ->whereBetween('created_at', [$this->startDate, $this->endDate])
            ->withCount('supervisedWomen')
            ->get()
            ->map(function ($mediator) {
                return [
                    $mediator->name,
                    $mediator->created_at->format('Y-m-d'),
                    $mediator->supervised_women_count
                ];
            });
    }

    public function headings(): array
    {
        return ['اسم الوسيط', 'تاريخ التسجيل', 'عدد النساء تحت إشرافه'];
    }
}
