<?php

namespace App\Exports;

use App\Models\Guest;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class GuestsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * ទាញយកទិន្នន័យទាំងអស់
    */
    public function collection()
    {
        return Guest::all();
    }

    /**
     * កំណត់ក្បាលតារាង (Header)
     */
    public function headings(): array
    {
        return [
            'ល.រ',
            'ឈ្មោះភ្ញៀវ',
            'លេខទូរស័ព្ទ',
            'ប្រាក់រៀល',
            'ប្រាក់ដុល្លារ',
            'កាលបរិច្ឆេទ',
        ];
    }

    /**
     * កំណត់ទិន្នន័យដែលត្រូវបង្ហាញ
     */
    public function map($guest): array
    {
        return [
            $guest->id,
            $guest->name,
            $guest->phone,
            number_format($guest->amount_riel) . ' ៛',
            '$' . number_format($guest->amount_usd, 2),
            $guest->created_at->format('d/m/Y H:i'),
        ];
    }
}