<?php

namespace App\Http\Controllers;

use App\Mail\AddNewUserMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index()
    {
        $users = User::latest()->get();
        return view('admin.pages.users.index', compact("users"));
    }

    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view("admin.pages.users.create");
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'type'  => 'required|in:admin,HR,applicant',
        ]);

        $password = Str::random(10);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($password),
            'type'     => $request->type,
        ]);

        // Send welcome email with credentials
        try {
            Mail::to($user->email)->send(new AddNewUserMail($user, $password));
        } catch (\Exception $e) {
            \Log::warning('Failed to send welcome email: ' . $e->getMessage());
        }

        return redirect()->route("user.index")->with("done", "User created successfully.");
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pages.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified user.
     */
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pages.users.edit', compact('user'));
    }

    /**
     * Update the specified user in storage.
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validatedData = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'type'  => 'required|in:admin,HR,applicant',
        ]);

        $user->update($validatedData);

        return redirect()->route('user.index')->with('done', 'User updated successfully.');
    }

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('user.index')->with('done', 'User deleted successfully.');
    }
}
