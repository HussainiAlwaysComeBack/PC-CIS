<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\patients;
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
     * @throws \Illuminate\Validation\ValidationException
     */
public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'confirmed', Rules\Password::defaults()],
        'ic_number' => ['required', 'string', 'unique:patients,ic_number'], // Validate against patients table
        'phone_number' => ['required', 'string'],
        'address' => ['required', 'string'],
        'allergies' => ['nullable', 'string'],
    ]);

    // Use a transaction to ensure both User and Patient are created or neither is
    $user = DB::transaction(function () use ($request) {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 0, // 0 for Patient
        ]);

        // Create the linked patient profile
        patients::create([
            'user_id' => $user->id,
            'name' => $request->name,
            'ic_number' => $request->ic_number,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'allergies'    => $request->allergies ?? 'None',
        ]);

        return $user;
    });

    event(new Registered($user));
    Auth::login($user);

    return redirect(route('dashboard', absolute: false));
}
}
