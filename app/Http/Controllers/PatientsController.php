<?php

namespace App\Http\Controllers;

use App\Models\patients;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PatientsController extends Controller{

public function index(Request $request)
{
    $query = patients::with('user');

    // If the user typed something in the search box
    if ($request->has('search')) {
        $search = $request->input('search');
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('ic_number', 'LIKE', "%{$search}%");
        });
        
    }

    $patients = $query->latest()->get();

    return view('staff.patients.index', compact('patients'));
}

   public function store(Request $request)
{
    $validated = $request->validate([
        'name'             => 'required|string|max:255',
        'ic_number'        => 'required|string|unique:patients,ic_number',
        'email'            => 'required|email|unique:users,email',
        'phone_number'     => 'required|string|max:20',
        'address'          => 'required|string',
        'allergies'        => 'nullable|string|max:1000',
        'current_symptoms' => 'nullable|string', // Added validation for symptoms
    ]);
    
    // We assign $patient outside so we can use it for the final redirect if needed
    $patient = DB::transaction(function () use ($request) {
        // 1. Create the User
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->ic_number),
            'role' => 0,
        ]);

        // 2. Create the Patient Profile
        $patient = new patients();
        $patient->user_id = $user->id;
        $patient->name = $request->name;
        $patient->ic_number = $request->ic_number;
        $patient->phone_number = $request->phone_number;
        $patient->address = $request->address;
        $patient->allergies = $request->allergies;
        $patient->save();

        // 3. INTERNAL QUEUE LOGIC (Moved inside the transaction)
        if ($request->action === 'register_and_queue' && $request->filled('current_symptoms')) {
            $todayCount = \App\Models\QueueTicket::whereDate('created_at', today())
                ->where('is_remote', false)
                ->count();
            
            $tokenNumber = 'W-' . (100 + $todayCount + 1);

            \App\Models\QueueTicket::create([
                'patient_id'       => $patient->id,
                'token_number'     => $tokenNumber,
                'current_symptoms' => $request->current_symptoms,
                'status'           => 'waiting',
                'is_remote'        => false,
            ]);
            
            // Store the token in the request so we can use it for the message later
            $request->merge(['generated_token' => $tokenNumber]);
        }

        return $patient; // Return the created patient
    });

    // 4. SMART REDIRECT
    if ($request->action === 'register_and_queue') {
        return redirect()->route('staff.queue') // Ensure this route name is correct
            ->with('success', "Patient registered and added to queue: " . $request->generated_token);
    }

    return redirect()->route('staff.patients.index')
        ->with('success', 'Patient and User account registered successfully!');
}




public function edit(patients $patient)
{
    // This allows the Staff to see the edit form for a specific patient
    return view('staff.patients.edit', compact('patient'));
}

public function update(Request $request, patients $patient)
{
    $validated = $request->validate([
    'name'         => 'required|string|max:255',
    'phone_number' => 'required|string',
    'address'      => 'required|string',
    'allergies'     => 'nullable|string',
    ]);

    $patient->update($validated);

    return redirect()->route('staff.patients.index')->with('success', 'Profile updated!');
}

    
}