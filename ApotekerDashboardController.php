<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ApotekerDashboardController extends Controller
{
    public function index()
    {
        // Jika ingin menampilkan data apoteker di dashboard
        // $apotekers = \App\Models\Apoteker::all();
        // return view('dashboard.apoteker', compact('apotekers'));

        return view('dashboard.apoteker'); // view minimal
    }
}
