<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\User\UpdateProfileRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    // Menampilkan halaman edit profil pengguna
    public function edit(): View
    {
        $user = Auth::user();

        return view('user.profile', compact('user'));
    }

    // Memperbarui profil, foto avatar, dan kata sandi pengguna
    public function update(UpdateProfileRequest $request): RedirectResponse
    {
        $user = Auth::user();
        $data = $request->validated();

        $updateData = [
            'name' => $data['name'],
            'phone' => $data['phone'] ?? $user->phone,
        ];

        if ($request->hasFile('avatar')) {
            $updateData['avatar'] = 'storage/' . $request->file('avatar')->store('avatars', 'public');
        }

        if (! empty($data['password'])) {
            if (empty($data['current_password']) || ! Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Kata sandi saat ini tidak cocok.']);
            }
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }
}
