<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    /**
     * Tampilkan halaman registrasi
     * HANYA jika users masih kosong
     */
    public function showRegistrationForm()
    {
        if (User::count() > 0) {
            abort(403, 'Registrasi sudah ditutup.');
        }

        return view('auth.register');
    }

    /**
     * Proses registrasi admin pertama
     */
    public function register(Request $request)
    {
        if (User::count() > 0) {
            abort(403, 'Registrasi sudah ditutup.');
        }

        $request->validate([
            'nama'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        DB::transaction(function () use ($request, &$user) {
    $user = User::create([
        'nama'     => $request->nama,
        'email'    => $request->email,
        'password' => Hash::make($request->password),
        'role_id'  => 1,
        'status'   => 1,
    ]);
});

    return redirect()->route('frontend.home')
    ->with('success', 'Admin berhasil dibuat.');

    }
}
