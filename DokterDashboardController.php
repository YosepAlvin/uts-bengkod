<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DokterDashboardController extends Controller
{
    public function index()
    {
        // Jika ingin menampilkan data dokter di dashboard
        // $dokters = \App\Models\Dokter::all();
        // return view('dashboard.dokter', compact('dokters'));

        return view('dashboard.dokter'); // view minimal
    }
}
