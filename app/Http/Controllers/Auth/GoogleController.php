<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\patients; // Ensure this matches your model name (lowercase 'p'?)
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;

class GoogleController extends Controller
{
    // This sends the user to Google
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    // This handles the user coming back FROM Google
    public function handleGoogleCallback()
{
    try {
        $googleUser = Socialite::driver('google')->user();

        // 1. Find the user first
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Create NEW user if they don't exist
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => Hash::make(Str::random(24)),
                'role' => 0, // Only new users become patients
            ]);
        }

        // 2. Ensure Patient Profile exists
        patients::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name' => $user->name,
                'ic_number' => 'G-' . strtoupper(Str::random(8)),
                'phone_number' => '000-000000',
                'address' => 'Update via Profile',
                'allergies' => 'None Disclosed',
            ]
        );

        Auth::login($user);
        return redirect()->route('dashboard');

    } catch (\Exception $e) {
        // MOVE THIS ABOVE THE REDIRECT TO SEE THE ERROR
        dd([
            'Message' => $e->getMessage(),
            'Line' => $e->getLine(),
            'File' => $e->getFile()
        ]); 
        
        // This code below will no longer be reached if dd() triggers
        \Log::error('Google Auth Error: ' . $e->getMessage());
        return redirect()->route('login')->with('error', 'Something went wrong.');
    }
}
    
}