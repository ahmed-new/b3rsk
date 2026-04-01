<?php

namespace App\Exports;

use App\Models\QuestionnaireQuestion;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AccountManagerUsersTemplateExport implements FromArray, WithHeadings
{
    protected string $role;

    public function __construct(string $role)
    {
        $this->role = $role;
    }

    public function headings(): array
    {
        $questionKeys = QuestionnaireQuestion::where('type', $this->role)
            ->where('is_active', true)
            ->orderBy('order_index')
            ->pluck('question_key')
            ->filter()
            ->values()
            ->all();

        return array_merge(['phone', 'email'], $questionKeys);
    }

    public function array(): array
    {
        return [];
    }
}
