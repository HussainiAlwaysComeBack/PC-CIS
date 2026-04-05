<?php

namespace App\Http\Controllers;



use Illuminate\Http\Request;
use App\Models\QueueTicket;
use App\Models\Medication;
use App\Models\prescriptions;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoctorController extends Controller
{
    public function index()
    {
        // Role check
        if (Auth::user()->role !== 2) {
            return redirect()->route('dashboard')->with('error', 'Unauthorized.');
        }

        $tickets = QueueTicket::whereIn('status', ['waiting', 'calling'])
            ->with('patient')
            ->orderBy('created_at', 'asc')
            ->get();

        return view('doctor.dashboard', compact('tickets'));
    }

    /**
     * Replaces both 'showConsultation' and 'consult'. 
     * Keeps it simple: One route, one method.
     */
    public function showConsultation($id)
    {
        $ticket = QueueTicket::with('patient.prescriptions.medication')->findOrFail($id);

        // Only fetch meds if we aren't already done
        $medications = ($ticket->status !== 'completed') ? Medication::all() : collect();

        return view('doctor.consult', compact('ticket', 'medications'));
    }

    /**
     * THE MISSING METHOD: This fixes your 500 Error
     */
    public function complete(Request $request, $id)
    {
        // 1. Validation: Frequency is now required if medications are selected
        $request->validate([
            'doctor_notes' => 'required|string',
            'medication_ids' => 'nullable|array',
            'frequencies' => 'required_with:medication_ids|array',
        ]);

        $ticket = QueueTicket::findOrFail($id);

        DB::transaction(function () use ($request, $ticket) {
            // 2. Update Ticket Status
            $ticket->update([
                'status' => 'pending_pharmacy',
                'diagnosis' => $request->doctor_notes,
                'doctor_notes' => $request->doctor_notes,
                'completed_at' => now(), // Professional touch: track completion time
            ]);

            // 3. Loop through selected IDs and grab their matching frequency
            if ($request->has('medication_ids')) {
                foreach ($request->medication_ids as $medId) {
                    // We pull the specific frequency using the medId as the key
                    $frequency = $request->frequencies[$medId] ?? 'As directed';

                    prescriptions::create([
                        'patient_id' => $ticket->patient_id,
                        'queue_ticket_id' => $ticket->id, // Fixed: your migration uses queue_ticket_id
                        'medication_id' => $medId,
                        'dosage' => 'Standard', // You can add a dosage input to Blade later
                        'frequency' => $frequency, // NO MORE ERROR 1364
                        'instructions' => $request->doctor_notes,
                    ]);
                }
            }
        });

        return redirect()->route('doctor.dashboard')->with('success', 'Consultation finalized and sent to Pharmacy.');
    }
}