<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\Keluarga;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung data dari database
        $pendudukCount = Penduduk::count();
        $keluargaCount = Keluarga::count();
        $rumahTanggaCount = Keluarga::count(); // Sesuaikan dengan model Anda
        $suratCount = 0; // Sesuaikan dengan model surat Anda jika ada
        $wilayahCount = 0; // Sesuaikan dengan model wilayah Anda jika ada
        $totalUsers = User::count();
        
        // Ambil penduduk terbaru (5 data terakhir)
        $recentPenduduk = Penduduk::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'pendudukCount',
            'keluargaCount',
            'rumahTanggaCount',
            'suratCount',
            'wilayahCount',
            'totalUsers',
            'recentPenduduk'
        ));
    }
}