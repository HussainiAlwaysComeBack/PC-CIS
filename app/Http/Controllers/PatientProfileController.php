<?php

namespace App\Http\Controllers;

use App\Models\patients;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PatientProfileController extends Controller
{
    public function show()
    {
        // 1. Try to find the patient record
        $patient = patients::where('user_id', Auth::id())->first();

        // 2. SELF-HEALING LOGIC: Create record if it doesn't exist
        if (!$patient) {
            $patient = patients::create([
                'user_id' => Auth::id(),
                'name'    => Auth::user()->name, // Sync name from User table
                'ic_number'    => 'Pending',
                'phone_number' => 'Pending',
                'address'      => 'Pending',
                'allergies'    => 'None'
            ]);
        }
        
        return view('patient.profile.show', compact('patient'));
    }

    public function update(Request $request)
    {
        // Use first() instead of firstOrFail to prevent random 404s
        $patient = patients::where('user_id', Auth::id())->first();

        $validated = $request->validate([
            'phone_number' => 'required|string',
            'address'      => 'required|string',
            'ic_number'    => 'nullable|string', // Added this so they can fix 'Pending'
        ]);

        $patient->update($validated);

        return redirect()->back()->with('success', 'Your profile has been updated.');
    }
}