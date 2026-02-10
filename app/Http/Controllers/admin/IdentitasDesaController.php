<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\IdentitasDesa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class IdentitasDesaController extends Controller
{
    public function index()
    {
        $desa = IdentitasDesa::first();

        return view('admin.identitas-desa.index', compact('desa'));
    }

    public function edit()
    {
        $desa = IdentitasDesa::firstOrCreate(
            [],
            [
                'nama_desa' => 'Desa Belum Diatur',
                'kecamatan' => '-',
                'kabupaten' => '-',
                'provinsi' => '-',
            ]
        );

        return view('admin.identitas-desa.edit', compact('desa'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|integer',

            'nama_desa' => 'nullable|string|max:255',
            'kode_desa' => 'nullable|string|max:100',
            'kode_bps_desa' => 'nullable|string|max:100',
            'kode_pos' => 'nullable|string|max:20',

            'kecamatan' => 'nullable|string|max:255',
            'kode_kecamatan' => 'nullable|string|max:100',
            'nama_camat' => 'nullable|string|max:255',
            'nip_camat' => 'nullable|string|max:50',

            'kabupaten' => 'nullable|string|max:255',
            'kode_kabupaten' => 'nullable|string|max:100',

            'provinsi' => 'nullable|string|max:255',
            'kode_provinsi' => 'nullable|string|max:100',

            'alamat_kantor' => 'nullable|string',
            'kantor_desa' => 'nullable|string|max:255',

            'email_desa' => 'nullable|email|max:255',
            'telepon_desa' => 'nullable|string|max:50',
            'ponsel_desa' => 'nullable|string|max:50',
            'website_desa' => 'nullable|url',

            'kepala_desa' => 'nullable|string|max:255',
            'nip_kepala_desa' => 'nullable|string|max:50',

            'nama_penanggungjawab_desa' => 'nullable|string|max:255',
            'no_ppwa' => 'nullable|string|max:50',

            'latitude' => 'nullable|string|max:50',
            'longitude' => 'nullable|string|max:50',
            'link_peta' => 'nullable|url',

            'logo_desa' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'gambar_kantor' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
        ]);

        $desa = IdentitasDesa::first() ?? new IdentitasDesa();

        // LOGO DESA
        if ($request->hasFile('logo_desa')) {
            if ($desa->logo_desa) {
                Storage::disk('public')->delete('logo-desa/' . $desa->logo_desa);
            }

            $desa->logo_desa = $request->file('logo_desa')
                ->store('logo-desa', 'public');
        }

        // GAMBAR KANTOR
        if ($request->hasFile('gambar_kantor')) {
            if ($desa->gambar_kantor) {
                Storage::disk('public')->delete('gambar-kantor/' . $desa->gambar_kantor);
            }

            $desa->gambar_kantor = $request->file('gambar_kantor')
                ->store('gambar-kantor', 'public');
        }

        $desa->fill($request->except(['logo_desa', 'gambar_kantor']));
        $desa->save();

        return redirect()
            ->route('admin.identitas-desa.index')
            ->with('success', 'Identitas Desa berhasil diperbarui');
    }
}
