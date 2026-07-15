<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'address' => ['required', 'string'],
        'phone' => ['required', 'string', 'max:20'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
    ]);

    // 1. Create User
    $user = User::create([
        'name' => $request->name,
        'address' => $request->address,
        'phone' => $request->phone,
        'email' => $request->email,
        'password' => Hash::make($request->password),
        'role' => 'user',
    ]);

    // 2. Create CUSTOMER (Oracle sequence)
    $customerSeq = DB::selectOne("
        SELECT CUSTOMER_ID_SEQ.NEXTVAL AS ID FROM DUAL
    ");

    $customerId = $customerSeq->ID;

   DB::table('CUSTOMER')->insert([
    'ID'         => $customerId,
    'USER_ID'    => $user->id,
    'NAME'       => $request->name,
    'EMAIL'      => $request->email,
    'ADDRESS'    => $request->address ?? 'Belum diisi',
    'PHONE'      => $request->phone ?? '-',
    'CREATED_AT' => now(),
]);

    event(new Registered($user));

    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
}
}
