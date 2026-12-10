<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateSettingRequest;
use App\Http\Requests\User\UpdateProfileRequest;
use App\Services\SettingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function __construct(protected SettingService $settings) {}

    // Menampilkan halaman pengaturan sistem dan profil admin
    public function edit(): View
    {
        $coinRate = $this->settings->getCoinRate();
        $minWithdraw = $this->settings->getMinWithdraw();
        $admin = Auth::user();

        return view('admin.settings', compact('coinRate', 'minWithdraw', 'admin'));
    }

    // Menyimpan pengaturan kurs Eco Coin dan minimal penarikan
    public function update(UpdateSettingRequest $request): RedirectResponse
    {
        $this->settings->updateMany($request->validated(), Auth::id());

        return back()->with('success', 'Pengaturan kurs koin & minimal withdraw berhasil disimpan.');
    }

    // Memperbarui data profil, avatar, dan kata sandi admin
    public function updateProfile(UpdateProfileRequest $request): RedirectResponse
    {
        $admin = Auth::user();
        $data = $request->validated();

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? $admin->phone,
        ];

        if ($request->hasFile('avatar')) {
            $updateData['avatar'] = 'storage/' . $request->file('avatar')->store('avatars', 'public');
        }

        if (! empty($data['password'])) {
            if (empty($data['current_password']) || ! Hash::check($data['current_password'], $admin->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
            }
            $updateData['password'] = Hash::make($data['password']);
        }

        $admin->update($updateData);

        return back()->with('success', 'Profil Admin berhasil diperbarui.');
    }
}
