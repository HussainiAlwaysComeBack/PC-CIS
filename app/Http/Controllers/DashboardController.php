<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\patients;
use App\Models\QueueTicket;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // DashboardController.php
    public function index()
    {
        $user = Auth::user();

        // 1. Role Redirects (Stay the same)
        if ($user->role === 3)
            return redirect()->route('admin.dashboard');
        if ($user->role === 2)
            return redirect()->route('doctor.dashboard');
        if ($user->role === 1)
            return redirect()->route('staff.dashboard');

        $patient = patients::where('user_id', $user->id)->first();

        // 2. THE FIX: Fetch the actual ticket data!
        $latestTicket = $patient
            ? QueueTicket::where('patient_id', $patient->id)->latest()->first()
            : null;

        // 3. Now that $latestTicket is NOT null, this query will actually work
        $activePrescriptions = $latestTicket
            ? $latestTicket->prescriptions()->with('medication')->get()
            : collect();

        // 4. Return the view
        return view('dashboard', [
            'patient' => $patient,
            'latestTicket' => $latestTicket,
            'activePrescriptions' => $activePrescriptions
        ]);
    }
}