<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // Dashboard mahasiswa
    public function mahasiswa()
    {
        return view('mahasiswa.dashboard.index');
    }

    // Dashboard admin
    public function admin()
    {
        return view('admin.dashboard.index');
    }
}
