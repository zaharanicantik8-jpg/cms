<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User; // <-- Hanya ini yang di-import
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function show()
    {
        return view('front.auth'); // Sesuaikan dengan lokasi file blade Anda
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'address'  => 'required|string',
            'phone'    => 'required|string',
        ]);

        $user = User::create([
    'name'     => $validated['name'],
    'email'    => $validated['email'],
    'password' => bcrypt($validated['password']),
    'address'  => $validated['address'],
    'phone'    => $validated['phone'],
    'role'     => 'user',
]);

        Auth::login($user);
        return redirect()->route('front.dashboard');
    }

  public function login(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    $user = User::where('email', $request->email)->first();


    if (!$user) {
        return back()->withErrors([
            'email' => 'Email tidak terdaftar.'
        ]);
    }

if (Hash::check($request->password, $user->password)) {

    Auth::login($user);

    $request->session()->regenerate();

    if ($user->role == 'admin') {
        return redirect()->route('admin.beranda');
    }


        return redirect()->route('front.dashboard');
    }

    return back()->withErrors([
        'email' => 'Email atau password salah.'
    ]);
}

    
    

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}