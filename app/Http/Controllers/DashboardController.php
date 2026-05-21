<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        if (!session('user')) {
            return redirect('/');
        }

        return view('dashboard');
    }
}