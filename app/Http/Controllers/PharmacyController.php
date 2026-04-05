<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use App\Models\prescriptions;
use App\Models\patients;
use App\Models\QueueTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PharmacyController extends Controller
{
    // ADMIN/INVENTORY VIEW (Existing)
    public function index()
    {
        return view('auth.Admin.inventory', [
            'medications' => Medication::latest()->get(),
            'prescriptions' => prescriptions::with(['patient', 'medication', 'doctor'])->latest()->get(),
            'patients' => patients::all(),
            'activeTickets' => QueueTicket::whereDate('created_at', today())->get()
        ]);
    }

    // STAFF/PHARMACIST CHECKLIST (New)
    public function staffIndex()
    {
        // Get prescriptions that are NOT dispensed yet, grouped by ticket
        // NOTE: This assumes you have a 'status' column in your prescriptions table.
        $pending = prescriptions::with(['patient', 'medication', 'queueTicket'])
            ->where('status', 'pending') 
            ->latest()
            ->get()
            ->groupBy('queue_ticket_id');

        return view('auth.staff.pharmacy-checklist', compact('pending'));
    }

    // DISPENSE ACTION (New)
    public function dispense($ticketId)
    {
        prescriptions::where('queue_ticket_id', $ticketId)
            ->update(['status' => 'dispensed']);

        return back()->with('success', 'Medication package marked as dispensed.');
    }

    // ... your existing storeMedication and storePrescription methods ...

    public function storeMedication(Request $request)
    {
        $valid = $request->validate([
            'name' => 'required|string',
            'dosage_form' => 'required|string',
            'strength' => 'required|string',
        ]);

        Medication::create($valid);
        return back()->with('success', 'Inventory Updated.');
    }

    public function storePrescription(Request $request)
    {
        $valid = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'medication_id' => 'required|exists:medications,id',
            'dosage' => 'required|string',
            'frequency' => 'required|string',
            'duration_days' => 'required|integer',
            'queue_ticket_id' => 'nullable|exists:queue_tickets,id'
        ]);

        // Inject the logged-in Doctor's ID
        $valid['doctor_id'] = Auth::id();

        prescriptions::create($valid);
        return back()->with('success', 'Prescription Issued Successfully.');
    }
}