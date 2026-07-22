<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SettingController extends Controller
{
    public function index()
    {
        $settings = Setting::query()->orderBy('name')->get();

        return view('settings.index', ['settings' => $settings]);
    }
    public function store(Request $request)
    {
        $attributes = $request->validate([
            'name' => 'required',
            'value' => 'required',
        ]);

        Setting::create([
            'name' => $attributes['name'],
            'slug' => Str::slug($attributes['name']),
            'value' => $attributes['value'],
        ]);

        return redirect()->route('settings.index');
    }
    public function update(Request $request)
    {
        $attributes = $request->validate([
            'setting' => 'nullable',
            'setting.*.value' => 'nullable',
        ]);
        // update value of all the settings, get names from input name
        foreach (($attributes['setting'] ?? []) as $setting) {
            Setting::where('slug', $setting['slug'])->update([
                'value' => $setting['value']
            ]);
        }
        return redirect()->route('settings.index');
    }
}
