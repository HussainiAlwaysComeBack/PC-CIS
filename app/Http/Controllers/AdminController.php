<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\QueueTicket;

class AdminController extends Controller
{
    // DELETE the old index() method. Use this instead:
public function index()
{
    return view('auth.Admin.dashboard', [
        'users' => User::whereIn('role', [1, 2])->latest()->get(), // Added latest() for the activity feed
        'staffCount' => User::where('role', 1)->count(),
        'doctorCount' => User::where('role', 2)->count(),
        'todayTickets' => QueueTicket::whereDate('created_at', today())->count(),
    ]);
}

    public function userStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'role' => 'required|in:1,2',
            'employee_id' => 'required|unique:users',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'employee_id' => $request->employee_id,
        ]);

        // Redirect to dashboard index
        return redirect()->route('admin.dashboard')->with('success', 'Medical Personnel Registered.');
    }

   public function userIndex()
{
    $users = User::whereIn('role', [1, 2])->get();
    return view('auth.Admin.users-index', compact('users'));
}
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Prevent the Admin from deleting themselves (Critical safety check)
        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot revoke your own access.');
        }

        $user->delete();

        return redirect()->route('admin.dashboard')->with('success', 'Personnel access revoked.');
    }
    // 1. Show the form to create a new user
    public function userCreate()
    {
        return view('auth.Admin.users-create');
    }

    // 2. Show the form to edit an existing user
    public function userEdit($id)
    {
        $user = User::findOrFail($id);
        return view('auth.Admin.users-edit', compact('user'));
    }

    // 3. Update the user data
    public function userUpdate(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => 'required|in:1,2',
            'employee_id' => 'required|unique:users,employee_id,' . $user->id,
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'employee_id' => $request->employee_id,
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Personnel updated successfully.');
    }

    // 4. Revoke access (Delete)
    public function userDestroy($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot revoke your own access.');
        }

        $user->delete();
        return redirect()->route('admin.dashboard')->with('success', 'Personnel removed.');
    }

    public function settings()
    {
        // Fetch all settings as a key-value pair
        $settings = \App\Models\Setting::pluck('value', 'key');
        return view('auth.Admin.settings', compact('settings'));
    }

    public function settingsUpdate(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            \App\Models\Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return redirect()->back()->with('success', 'System configurations updated.');
    }

}