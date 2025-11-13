<?php
namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        // Validasi custom untuk profile
        $validated = $request->validate([
            'name' => [
                'required', 
                'string', 
                'max:15', 
                'regex:/^[a-zA-Z\s]+$/' // Hanya huruf dan spasi
            ],
            'email' => [
                'required', 
                'string', 
                'email', 
                'max:50', 
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/', // Harus @gmail.com
                'unique:users,email,' . $request->user()->id
            ],
        ], [
            // Custom error messages
            'name.required' => 'Nama tidak boleh kosong.',
            'name.regex' => 'Nama hanya boleh berisi huruf, tidak boleh mengandung angka.',
            'name.max' => 'Nama maksimal 15 karakter.',
            'email.required' => 'Email tidak boleh kosong.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan domain @gmail.com',
            'email.max' => 'Email maksimal 15 karakter.',
            'email.unique' => 'Email sudah digunakan oleh pengguna lain.',
        ]);

        $request->user()->fill($validated);

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/' // Minimal 8 karakter, harus ada huruf dan angka
            ],
        ], [
            // Custom error messages
            'current_password.required' => 'Password saat ini harus diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru tidak boleh kosong.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.regex' => 'Password harus mengandung kombinasi huruf dan angka.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return Redirect::route('profile.edit')->with('success', 'Password berhasil diubah!');
    }

    
}