<?php

namespace App\Exports;

use App\Models\PaymentRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AllRequestsExport implements FromCollection, WithHeadings
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return PaymentRequest::with('user')
            ->whereBetween('requested_at', [$this->startDate, $this->endDate])
            ->get()
            ->map(function($item) {
                return [
                    'اسم الراسل' => $item->user->name,
                    'الايميل' => $item->user->email,
                    'تاريخ الطلب' => $item->requested_at,
                    'الحالة' => $item->status ?? 'غير محدد',
                ];
            });
    }

    public function headings(): array
    {
        return ['اسم الراسل', 'الايميل', 'تاريخ الطلب', 'الحالة'];
    }
}
