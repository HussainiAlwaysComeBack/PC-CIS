<?php
use App\http\Controllers\PatientsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\PatientProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PharmacyController;
use App\Http\Controllers\PharmacyWorkflowController;
use App\Http\Controllers\Auth\GoogleController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});
//patient's dashboard route
// web.php
// This is the ONLY thing you need for the dashboard route.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/queue/store', [QueueController::class, 'store'])->name('queue.store');
    Route::get('/queue/display', [QueueController::class, 'display'])->name('queue.display');
});

// Admin Territory
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {

    // The Dashboard (URL: /admin/dashboard | Name: admin.dashboard)
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // User Management (Doctors & Staff)
    Route::get('/users', [AdminController::class, 'userIndex'])->name('users.index');
    Route::get('/users/create', [AdminController::class, 'userCreate'])->name('users.create');
    Route::post('/users', [AdminController::class, 'userStore'])->name('users.store');
    Route::get('/users/{id}/edit', [AdminController::class, 'userEdit'])->name('users.edit');
    Route::put('/users/{id}', [AdminController::class, 'userUpdate'])->name('users.update');
    Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('/settings', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    // Add the missing Delete route so your "Revoke" button works!
    Route::delete('/users/{id}', [AdminController::class, 'userDestroy'])->name('users.destroy');
    Route::middleware(['auth'])->prefix('admin')->group(function () {
        Route::get('/inventory', [PharmacyController::class, 'index'])->name('inventory.index');
        Route::post('/medication', [PharmacyController::class, 'storeMedication'])->name('medication.store');
        Route::post('/prescription', [PharmacyController::class, 'storePrescription'])->name('prescription.store');
    });
});

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

// Doctor's Area
Route::middleware(['auth', 'isDoctor'])->prefix('doctor')->name('doctor.')->group(function () {

    // Doctor Dashboard (The list of patients waiting for consultation)
    Route::get('/dashboard', [DoctorController::class, 'index'])->name('dashboard');

    // The Consultation Room (Where the "One-Touch" buttons live)
    Route::get('/consult/{ticket}', [DoctorController::class, 'showConsultation'])->name('consult');

    // The Action to complete and prescribe
    Route::post('/consult/{ticket}/complete', [DoctorController::class, 'complete'])->name('complete');
});

Route::middleware(['auth', 'isStaff'])->prefix('staff')->group(function () {
    // Staff Dashboard
    Route::get('/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');

    // Patient Management (The Directory)
    Route::get('/patients', [PatientsController::class, 'index'])->name('staff.patients.index');
    Route::get('/staff/patients/{id}', [StaffController::class, 'showPatient'])->name('staff.patients.show');

    // Patient Creation
    Route::get('/patients/create', [StaffController::class, 'create'])->name('patients.create');
    Route::post('/patients', [PatientsController::class, 'store'])->name('patients.store');

    // to edit patient info
    Route::get('/patients/{patient}/edit', [PatientsController::class, 'edit'])->name('patients.edit');
    Route::put('/patients/{patient}', [PatientsController::class, 'update'])->name('patients.update');

    // Queue Management
    Route::patch('/queue/{ticket}/call', [QueueController::class, 'callPatient'])->name('queue.call');
    Route::patch('/queue/{ticket}/consult', [QueueController::class, 'startConsultation'])->name('queue.consult');
    Route::get('/queue', [QueueController::class, 'index'])->name('staff.queue');
    
    // Change this in routes/web.php
Route::get('/pharmacy', [PharmacyWorkflowController::class, 'index'])->name('staff.pharmacy.index');
Route::patch('/pharmacy/dispense/{ticketId}', [PharmacyWorkflowController::class, 'dispense'])->name('staff.pharmacy.dispense');

});

// Patient Territory
Route::middleware(['auth', 'role:0'])
    ->prefix('patient')
    ->name('patient.') // Prefix is "patient."
    ->group(function () {
        // Changing 'profile' to 'profile.show'
        Route::get('/profile', [PatientProfileController::class, 'show'])->name('profile.show');

        Route::put('/profile', [PatientProfileController::class, 'update'])->name('profile.update');
    });





require __DIR__ . '/auth.php';
