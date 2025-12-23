<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\Request;

class GuestController extends Controller
{
    /**
     * បង្ហាញទំព័រដើម និងទិន្នន័យដែលមានស្រាប់
     */
    public function index()
    {
        // ទាញយកទិន្នន័យភ្ញៀវទាំងអស់ (អ្នកមកក្រោយនៅលើគេ)
        $guests = Guest::latest()->get();
        
        return view('guests.index', compact('guests'));
    }

    /**
     * រក្សាទុកទិន្នន័យថ្មី (AJAX Request)
     */
    public function store(Request $request)
    {
        // ១. ពិនិត្យទិន្នន័យ (Validation)
        $request->validate([
            'name' => 'required',
        ]);

        // ២. បញ្ចូលទិន្នន័យទៅក្នុង Database
        $guest = Guest::create([
            'name' => $request->name,
            'address' => $request->address, // <--- បន្ថែមបន្ទាត់នេះ
            'phone' => $request->phone, // បើមាន
            // ប្រើ ?? 0 ដើម្បីការពារកុំឱ្យ Error បើគាត់មិនបានដាក់ចំនួនលុយ
            'amount_riel' => $request->amount_riel ?? 0, 
            'amount_usd' => $request->amount_usd ?? 0,
        ]);

        // ៣. គណនាលុយសរុបទាំងអស់ឡើងវិញភ្លាមៗ (ដើម្បី Update នៅលើក្បាលតារាង)
        $totalRiel = Guest::sum('amount_riel');
        $totalUsd = Guest::sum('amount_usd');

        // ៤. ឆ្លើយតបទៅវិញជាទម្រង់ JSON (ដើម្បីឱ្យ JavaScript យកទៅប្រើ)
        return response()->json([
            'status' => 'success',
            'message' => 'បានកត់ត្រាជោគជ័យ!',
            // ផ្ញើទិន្នន័យភ្ញៀវថ្មីត្រឡប់ទៅវិញ ដើម្បីយកទៅគូរជាតារាង
            'data' => [
                'name' => $guest->name,
                'address' => $guest->address ?? '-', // <--- បញ្ជូនអាសយដ្ឋានទៅវិញ
                // Format លេខអោយស្អាត (ឧទាហរណ៍: 40,000 ៛)
                'amount_riel' => number_format($guest->amount_riel) . ' ៛',
                'amount_usd' => '$' . number_format($guest->amount_usd, 2),
                'date' => $guest->created_at->format('h:i A | d-M-Y'),
                // ផ្ញើលេខសុទ្ធទៅផង ក្រែងលោត្រូវការ Check លក្ខខណ្ឌក្នុង JS
                'raw_riel' => $guest->amount_riel,
                'raw_usd' => $guest->amount_usd,
            ],
            // ផ្ញើលុយសរុបថ្មីទៅវិញ
            'totals' => [
                'riel' => number_format($totalRiel) . ' ៛',
                'usd' => '$' . number_format($totalUsd, 2),
            ]
        ]);
    }
    
}