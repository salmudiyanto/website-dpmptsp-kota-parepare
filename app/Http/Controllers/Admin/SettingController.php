<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SiteSetting;

class SettingController extends Controller
{
    /**
     * Display settings form grouped by tabs.
     */
    public function index()
    {
        $settings = SiteSetting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request)
    {
        $data = $request->except(['_token', '_method']);

        foreach ($data as $key => $val) {
            $setting = SiteSetting::where('key', $key)->first();
            if ($setting) {
                if ($setting->type === 'json' && is_array($val)) {
                    $setting->value = json_encode($val);
                } else {
                    $setting->value = $val;
                }
                $setting->save();
            } else {
                SiteSetting::create([
                    'group' => 'general',
                    'key' => $key,
                    'value' => is_array($val) ? json_encode($val) : $val,
                    'type' => is_array($val) ? 'json' : 'text',
                    'label' => ucwords(str_replace(['_', '-'], ' ', $key)),
                ]);
            }
        }

        return redirect()->route('admin.settings.index')->with('success', 'Pengaturan website berhasil diperbarui.');
    }
}

