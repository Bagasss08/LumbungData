<?php

namespace App\Http\Controllers;

use App\Models\IdentitasDesa;
use App\Models\Konten;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Ambil data identitas desa (ambil yang pertama atau sesuai user)
        $identitas_desa = IdentitasDesa::first();
        
        // Jika tidak ada data, buat object kosong untuk menghindari error
        if (!$identitas_desa) {
            $identitas_desa = new IdentitasDesa();
        }

        // Data statistik (sesuaikan dengan struktur database Anda)
        $total_penduduk = 0; // Query dari tabel penduduk
        $total_keluarga = 0; // Query dari tabel keluarga
        $total_dusun = 0; // Query dari tabel dusun
        $total_rt_rw = 0; // Query dari tabel RT/RW
        
        // Ambil konten/artikel terbaru (limit 6 untuk home page)
        $konten = Konten::where('status', 'publish')
            ->orderBy('tanggal_publish', 'desc')
            ->limit(6)
            ->get();

        return view('frontend.home', compact(
            'identitas_desa',
            'total_penduduk',
            'total_keluarga',
            'total_dusun',
            'total_rt_rw',
            'konten'
        ));
    }
}