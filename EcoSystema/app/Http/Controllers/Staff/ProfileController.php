<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // Menampilkan halaman edit profil petugas beserta info titik tugas
    public function edit(): View
    {
        $staff = Auth::user()->load('collectionPoint');

        return view('staff.profile', compact('staff'));
    }

    // Memperbarui data profil, avatar, dan kata sandi petugas
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $staff = Auth::user();
        $data = $request->validated();

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? $staff->phone,
        ];

        if ($request->hasFile('avatar')) {
            $updateData['avatar'] = 'storage/' . $request->file('avatar')->store('avatars', 'public');
        }

        if (! empty($data['password'])) {
            if (empty($data['current_password']) || ! Hash::check($data['current_password'], $staff->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
            }
            $updateData['password'] = Hash::make($data['password']);
        }

        $staff->update($updateData);

        return back()->with('success', 'Profil petugas berhasil diperbarui.');
    }
}
