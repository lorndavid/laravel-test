<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Setting; // កុំភ្លេចហៅ Setting មកប្រើ
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GuestsExport;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportExcel()
    {
        return Excel::download(new GuestsExport, 'guests_list.xlsx');
    }

    public function exportPdf()
    {
        $guests = Guest::all();
        $setting = Setting::first(); // ទាញយកឈ្មោះកូនកម្លោះក្រមុំ
        
        // ហៅ View ហើយបញ្ជូនទិន្នន័យទៅ
        return Pdf::loadView('exports.guests_print', compact('guests', 'setting'))
                  ->setPaper('a4')
                  ->download('guests_list.pdf');
    }
}