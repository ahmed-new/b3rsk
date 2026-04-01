<?php

namespace App\Exports;

use App\Models\PaymentRequest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RequestsWithStatusExport implements FromCollection, WithHeadings
{
    protected $startDate;
    protected $endDate;
    protected $status;

    public function __construct($startDate, $endDate, $status = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
    }

    public function collection()
    {
        $query = PaymentRequest::with('user')
            ->whereBetween('requested_at', [$this->startDate, $this->endDate]);

        if ($this->status) {
            $query->where('status', $this->status);
        }

        return $query->get()->map(function($item) {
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
