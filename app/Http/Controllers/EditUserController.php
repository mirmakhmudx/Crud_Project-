<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateUserRequest;
use App\Models\UserManagement;
use Illuminate\Http\Request;

class EditUserController extends Controller
{
    public function editPage($id)
    {
        $user = UserManagement::findOrFail($id);
        return view('editUser', compact('user'));
    }


    public function editPost(UpdateUserRequest $request, $id)
    {
        $editUserId = UserManagement::findOrFail($id);

       $data = $request->validated();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $filePath = public_path('images/' . $filename);
            $file->move(public_path('images'), $filename);
            $editUserId->image = 'images/' . $filename;
        }

        $editUserId->update($data);
        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }


}
