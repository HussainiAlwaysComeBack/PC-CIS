<?php

namespace App\Http\Controllers;
use App\Models\patients;
use App\Models\prescriptions;
use App\Models\QueueTicket;

use Illuminate\Http\Request;

class StaffController extends Controller
{
  public function index() {
    return view('staff.dashboard', [
        'patientCount' => patients::count(),
        'queueToday' => QueueTicket::whereDate('created_at', today())->count(),
        'pendingPharmacy' => prescriptions::where('status', 'pending')->count(),
        'latestPatient' => patients::latest()->first(),
    ]);
}
    public function create()
{
    return view('staff.patients.create');
}
    public function showPatient($id)
{
    $patient = patients::with(['prescriptions.medication', 'prescriptions.doctor'])
        ->findOrFail($id);

    return view('staff.patients.show', compact('patient'));
}

}
