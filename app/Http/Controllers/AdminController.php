<?php

namespace App\Http\Controllers;

use App\Models\User;

class AdminController extends Controller
{
    public function index()
    {
        $sessionUser = session('user');

        if (!$sessionUser || $sessionUser->role != 'admin') {
            return redirect('/');
        }

        $users = User::where('approved', false)
                    ->where('role', 'user')
                    ->get();

        return view('admin', compact('users'));
    }

    public function approve($id)
    {
        User::where('id', $id)->update([
            'approved' => true
        ]);

        return redirect('/admin');
    }
    
}