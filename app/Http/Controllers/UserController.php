<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Models\UserManagement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    public function index()
    {
        $users = UserManagement::all();
        return view('allUsers', compact('users'));
    }

    public function create()
    {
        return view('createUser', );
    }


    public function store(StoreUserRequest $request)
    {
        $user = UserManagement::create($request->validated());
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
            $user->update(['photo' => $photoPath]);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }


    public function destroy($id)
    {
        $user = UserManagement::findOrFail($id);

        if ($user->photo) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'User deleted successfully.');
    }



}
