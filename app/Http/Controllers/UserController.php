<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
     public function index()
    {
        $users = DB::table('users')->get();

        return view('users', compact('users'));
    }

   public function create(Request $request)
{
    DB::table('users')->insert([
        'name' => $request->name,
        'email' => $request->email,
        'password' => bcrypt('123456')
    ]);

    return redirect('users');
}

    public function delete($id)
    {
        DB::table('users')->where('id', $id)->delete();

        return redirect('users');
    }

    public function edit($id)
    {
        $user = DB::table('users')->where('id', $id)->first();

        $users = DB::table('users')->get();

        return view('users', compact('users', 'user'));
    }

  public function update(Request $request)
{
    $request->validate([
        'name' => 'required',
        'email' => 'required|email'
    ]);

    DB::table('users')
        ->where('id', $request->id)
        ->update([
            'name' => $request->name,
            'email' => $request->email
        ]);

    return redirect('users');
}

}
