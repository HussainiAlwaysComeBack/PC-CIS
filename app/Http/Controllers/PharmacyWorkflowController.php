<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\prescriptions;

class PharmacyWorkflowController extends Controller
{
   public function index() {
    return view('auth.Staff.pharmacy-checklist', [
        // Group by ticket so the pharmacist sees one "Package" per patient
        'pending' => prescriptions::with(['patient', 'medication'])
                        ->where('status', 'pending')
                        ->latest()
                        ->get()
                        ->groupBy('queue_ticket_id'),
        
        'completed' => prescriptions::with(['patient', 'medication'])
                        ->where('status', 'dispensed')
                        ->whereDate('updated_at', today())
                        ->latest()
                        ->get()
    ]);
}

public function dispense($ticketId) {
    prescriptions::where('queue_ticket_id', $ticketId)->update(['status' => 'dispensed']);
    return back()->with('success', 'Medicine dispensed and inventory recorded.');
}
}
