<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form() { return view('auth.login'); }

    public function login(Request $r) {
        $data = $r->validate(
            ['username' => 'required|string', 'password' => 'required|string'],
            ['required' => ':attribute wajib diisi.']
        );
        if (!Auth::attempt($data)) {
            return back()->withErrors(['username' => 'Username atau password salah.'])->onlyInput('username');
        }
        $r->session()->regenerate();
        return redirect()->intended(route('jadwal.index'));
    }

    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('beranda');
    }
}
