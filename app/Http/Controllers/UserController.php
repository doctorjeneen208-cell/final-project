<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        return view('users', compact('users'));
    }

    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email'
        ],[
            'name.required' => 'User name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Enter a valid email.'
        ]);

        $user = new User;

        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt('123456');

        $user->save();

        return redirect()->back();
    }

    public function delete($id)
    {
        $user = User::find($id);

        $user->delete();

        return redirect()->back();
    }

    public function edit($id)
    {
        $user = User::find($id);

        $users = User::all();

        return view('users', compact('users', 'user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|max:50',
            'email' => 'required|email'
        ],[
            'name.required' => 'User name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Enter a valid email.'
        ]);

        $user = User::find($request->id);

        $user->name = $request->name;
        $user->email = $request->email;

        $user->save();

        return redirect('users');
    }
}
