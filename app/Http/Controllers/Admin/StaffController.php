<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\StaffDetail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $staffMembers = User::where('role','staff')->with('staffDetail')->get();
        return view('admin.staff.index',compact('staffMembers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Step 1: Validate the submitted form data
        $validated=$request->validate([
           'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:8',

        'staff_number' => 'required|string|unique:staff_details,staff_number',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'gender' => 'nullable|in:Male,Female,Other',
        'date_of_birth' => 'nullable|date',
        'designation' => 'required|string|max:255',
        'joining_date' => 'nullable|date',
        ]);
         // Step 2: Save records in both tables together
    DB::transaction(function () use ($validated) {

        // Create login account in users table
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'staff',
        ]);


        // Create personal details in staff_details table
        $user->staffDetail()->create([
            'staff_number' => $validated['staff_number'],
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'date_of_birth' => $validated['date_of_birth'] ?? null,
            'designation' => $validated['designation'],
            'joining_date' => $validated['joining_date'] ?? null,
        ]);
    });

    // Step 3: Redirect to Staff List
    return redirect()
        ->route('admin.staff.index')
        ->with('success', 'Staff member created successfully!');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $staff = User::where('role','staff')->with('staffDetail')->findOrFail($id);
        return view('admin.staff.show',compact('staff'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $staff = User::where('role','staff')->with('staffDetail')->findOrFail($id);
        return view('admin.staff.edit',compact('staff'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // find the existinf staff user
        $staff = User::where('role','staff')->with('staffDetail')->findOrFail($id);


    // Step 2: Validate the submitted data
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $staff->id,

        'staff_number' => 'required|string|unique:staff_details,staff_number,' . $staff->staffDetail->id,

        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'gender' => 'nullable|in:Male,Female,Other',
        'date_of_birth' => 'nullable|date',
        'designation' => 'required|string|max:255',
        'joining_date' => 'nullable|date',
    ]);

    // Step 3: Update the users table
    $staff->update([
        'name' => $validated['name'],
        'email' => $validated['email'],
    ]);

    // Step 4: Update the staff_details table
    $staff->staffDetail->update([
        'staff_number' => $validated['staff_number'],
        'phone' => $validated['phone'] ?? null,
        'address' => $validated['address'] ?? null,
        'gender' => $validated['gender'] ?? null,
        'date_of_birth' => $validated['date_of_birth'] ?? null,
        'designation' => $validated['designation'],
        'joining_date' => $validated['joining_date'] ?? null,
    ]);

    // Step 5: Redirect to staff list
    return redirect()
        ->route('admin.staff.index')
        ->with('success', 'Staff details updated successfully!');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
       $staff =  User::where('role','staff')->findOrFail($id);
       $staff->delete();
       return redirect()->route('admin.staff.index')->with('success', 'staff ,member deleted successfully!');
          
    }
}
