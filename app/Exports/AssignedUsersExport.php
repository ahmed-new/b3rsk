<?php
namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AssignedUsersExport implements FromCollection, WithHeadings
{
    protected $adminId;
    protected $restricted;

    public function __construct($adminId, $restricted = null)
    {
        $this->adminId = $adminId;
        $this->restricted = $restricted;
    }

    public function collection()
    {
        $query = User::where('account_manager_id', $this->adminId);

        if (!is_null($this->restricted)) {
            $query->where('restricted', $this->restricted);
        }

        return $query->select('id', 'name', 'email', 'created_at', 'role', 'restricted')->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'الاسم',
            'الإيميل',
            'تاريخ التسجيل',
            'الدور',
            'مقيد/غير مقيد',
        ];
    }
}
