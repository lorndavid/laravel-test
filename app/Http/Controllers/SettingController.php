<?php

namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller {
    public function index() {
        $setting = Setting::first(); // យកទិន្នន័យជួរទីមួយ
        return view('settings.index', compact('setting'));
    }

    public function update(Request $request) {
        $setting = Setting::first();
        if(!$setting) {
            $setting = new Setting();
        }
        $setting->fill($request->all());
        $setting->save();
        return back()->with('success', 'ព័ត៌មានត្រូវបានរក្សាទុក!');
    }
}