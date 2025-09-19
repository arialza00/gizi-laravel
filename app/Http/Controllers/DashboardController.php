<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Balita;
use App\Models\Kunjungan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBalita = Balita::count();
        $totalKunjungan = Kunjungan::count();

        // Data grafik contoh
        $tanggal = Kunjungan::orderBy('tgl_kunjungan')->pluck('tgl_kunjungan');
        $berat = Kunjungan::orderBy('tgl_kunjungan')->pluck('berat_badan');

        return view('dashboard', compact('totalBalita', 'totalKunjungan', 'tanggal', 'berat'));
    }
}
