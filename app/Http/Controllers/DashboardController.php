<?php

namespace App\Http\Controllers;

use App\Models\Hewan;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $jumlah_hewan = Hewan::count();
        $jumlah_pemilik = Pemilik::count();

        return view('dashboard.index', compact('jumlah_hewan', 'jumlah_pemilik'));
    }
}
