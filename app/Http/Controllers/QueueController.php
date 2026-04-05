<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\patients;
use App\Models\QueueTicket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class QueueController extends Controller
{
    // The Staff View: See everyone waiting
    public function index()
    {
        $queues = QueueTicket::with('patient')
            ->whereIn('status', ['waiting', 'calling', 'consulting'])
            ->orderBy('created_at', 'asc')
            ->get();

        return view('staff.queue.index', compact('queues'));
    }

    // The Action: Check a patient into the queue
   public function store(Request $request)
{
    $request->validate([
        'current_symptoms' => 'required|string|min:3',
        'patient_id' => 'nullable|exists:patients,id',
    ]);

    // Wrap the entire logic in a Transaction
    return DB::transaction(function () use ($request) {
        
        if ($request->has('patient_id') && $request->patient_id) {
            $patient = patients::findOrFail($request->patient_id);
            $isRemote = false;
        } else {
            $patient = patients::where('user_id', Auth::id())->first();
            
            if (!$patient) {
                return redirect()->back()->with('error', 'Patient record not found.');
            }
            $isRemote = Auth::user()->role == 0;
        }

        $prefix = $isRemote ? 'R-' : 'W-';

        // THE FIX: Added lockForUpdate() to prevent race conditions
        $latestTicketToday = QueueTicket::where('token_number', 'LIKE', "{$prefix}%")
            ->whereDate('created_at', today())
            ->latest('id')
            ->lockForUpdate() // <--- THIS BLOCKS OTHER REQUESTS UNTIL THIS ONE FINISHES
            ->first();

        if ($latestTicketToday) {
            $parts = explode('-', $latestTicketToday->token_number);
            $lastNumber = (int) end($parts);
            $tokenNumber = $prefix . ($lastNumber + 1);
        } else {
            $tokenNumber = $prefix . '101';
        }

        // Create the Ticket inside the same transaction
        QueueTicket::create([
            'patient_id'       => $patient->id,
            'token_number'     => $tokenNumber,
            'current_symptoms' => $request->current_symptoms,
            'status'           => 'waiting',
            'is_remote'        => $isRemote,
        ]);

        return redirect()->route('dashboard')->with('success', "Token $tokenNumber created successfully!");
    });
}
public function callPatient(QueueTicket $ticket)
{
    // Update status to calling
    $ticket->update(['status' => 'calling']);
    
    return redirect()->back()->with('success', "Calling Token {$ticket->token_number}");
}

public function startConsultation(QueueTicket $ticket)
{
    // Move to consulting (removes the 'pulse' and voice alert for patient)
    $ticket->update(['status' => 'consulting']);
    
    return redirect()->route('dashboard')->with('success', "Patient {$ticket->token_number} is now in consultation.");
}

}
