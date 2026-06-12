<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    private function getSettingsPath()
    {
        return storage_path('app/settings.json');
    }

    private function getSettings()
    {
        $path = $this->getSettingsPath();
        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true) ?: $this->getDefaults();
        }
        return $this->getDefaults();
    }

    private function getDefaults()
    {
        return [
            'platform_name' => 'Sumsel Peduli',
            'contact_email' => 'kontak@sumselpeduli.org',
            'contact_phone' => '081234567890',
            'min_donation' => 10000,
            'platform_fee_percent' => 5,
            'maintenance_mode' => false,
        ];
    }

    public function index()
    {
        $settings = $this->getSettings();
        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'platform_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'contact_phone' => 'required|string|max:30',
            'min_donation' => 'required|numeric|min:1000',
            'platform_fee_percent' => 'required|numeric|min:0|max:100',
            'maintenance_mode' => 'nullable|in:on,1,0',
            'avatar' => 'nullable|image|max:2048|mimes:jpeg,png,jpg,webp',
        ]);

        // Save platform settings to settings.json
        $settings = [
            'platform_name' => $request->input('platform_name'),
            'contact_email' => $request->input('contact_email'),
            'contact_phone' => $request->input('contact_phone'),
            'min_donation' => (float) $request->input('min_donation'),
            'platform_fee_percent' => (float) $request->input('platform_fee_percent'),
            'maintenance_mode' => $request->has('maintenance_mode') && in_array($request->input('maintenance_mode'), ['on', '1', 1, true], true) ? true : false,
        ];

        $settingsPath = $this->getSettingsPath();
        $dir = dirname($settingsPath);
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        file_put_contents($settingsPath, json_encode($settings, JSON_PRETTY_PRINT));

        // Handle profile photo upload
        if ($request->hasFile('avatar')) {
            $user = auth()->user();

            // Delete old avatar if it exists
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            // Store new avatar in 'avatars' folder within public disk
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->update(['avatar_path' => $path]);
        }

        return back()->with('success', 'Pengaturan platform dan profil berhasil diperbarui.');
    }
}
