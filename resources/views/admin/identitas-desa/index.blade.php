@extends('layouts.admin')

@section('title', 'Identitas Desa')

@section('content')
<div class="space-y-6">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">Identitas Desa</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola informasi identitas dan profil desa</p>
        </div>
        <a href="{{ route('admin.identitas-desa.edit') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-gradient-to-r from-emerald-600 to-teal-600 text-white rounded-xl">
            Edit Data Desa
        </a>
    </div>

    <!-- HERO -->
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-teal-700 shadow-2xl">
        <div class="relative px-8 py-12">
            <div class="flex flex-col md:flex-row items-center gap-8">

                <!-- LOGO -->
                <div class="w-32 h-32 rounded-2xl bg-white/20 p-4 flex items-center justify-center">
                    @if($desa?->logo_desa)
                        <img src="{{ asset('storage/'.$desa->logo_desa) }}" class="object-contain">
                    @endif
                </div>

                <!-- INFO UTAMA -->
                <div class="text-white">
                    <h2 class="text-4xl font-bold">{{ $desa->nama_desa }}</h2>
                    <p class="mt-2 text-sm">
                        Kecamatan {{ $desa->kecamatan }} • Kabupaten {{ $desa->kabupaten }} • {{ $desa->provinsi }}
                    </p>
                    <p class="mt-2 text-sm">
                        Kepala Desa: <strong>{{ $desa->kepala_desa }}</strong>
                    </p>
                </div>

            </div>
        </div>
    </div>

    <!-- GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KIRI -->
        <div class="lg:col-span-2 space-y-6">

            <!-- IDENTITAS DESA -->
            <div class="bg-white rounded-2xl border p-6">
                <h3 class="font-bold mb-4">Identitas Desa</h3>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt>Nama Desa</dt><dd>{{ $desa->nama_desa }}</dd></div>
                    <div><dt>Kode Desa</dt><dd>{{ $desa->kode_desa }}</dd></div>
                    <div><dt>Kode BPS Desa</dt><dd>{{ $desa->kode_bps_desa }}</dd></div>
                    <div><dt>Kode Pos</dt><dd>{{ $desa->kode_pos }}</dd></div>
                    <div><dt>Kantor Desa</dt><dd>{{ $desa->kantor_desa }}</dd></div>
                </dl>
            </div>

            <!-- PEMERINTAH DESA -->
            <div class="bg-white rounded-2xl border p-6">
                <h3 class="font-bold mb-4">Pemerintah Desa</h3>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt>Kepala Desa</dt><dd>{{ $desa->kepala_desa }}</dd></div>
                    <div><dt>NIP Kepala Desa</dt><dd>{{ $desa->nip_kepala_desa }}</dd></div>
                    <div><dt>Penanggung Jawab</dt><dd>{{ $desa->nama_penanggungjawab_desa }}</dd></div>
                    <div><dt>No PPWA</dt><dd>{{ $desa->no_ppwa }}</dd></div>
                </dl>
            </div>

            <!-- WILAYAH -->
            <div class="bg-white rounded-2xl border p-6">
                <h3 class="font-bold mb-4">Wilayah Administratif</h3>
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div><dt>Kecamatan</dt><dd>{{ $desa->kecamatan }}</dd></div>
                    <div><dt>Kode Kecamatan</dt><dd>{{ $desa->kode_kecamatan }}</dd></div>
                    <div><dt>Kabupaten</dt><dd>{{ $desa->kabupaten }}</dd></div>
                    <div><dt>Kode Kabupaten</dt><dd>{{ $desa->kode_kabupaten }}</dd></div>
                    <div><dt>Provinsi</dt><dd>{{ $desa->provinsi }}</dd></div>
                    <div><dt>Kode Provinsi</dt><dd>{{ $desa->kode_provinsi }}</dd></div>
                </dl>
            </div>

        </div>

        <!-- KANAN -->
        <div class="space-y-6">

            <!-- KONTAK -->
            <div class="bg-white rounded-2xl border p-6">
                <h3 class="font-bold mb-4">Kontak Desa</h3>
                <dl class="space-y-3 text-sm">
                    <div><dt>Alamat Kantor</dt><dd>{{ $desa->alamat_kantor }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $desa->email_desa }}</dd></div>
                    <div><dt>Telepon</dt><dd>{{ $desa->telepon_desa }}</dd></div>
                    <div><dt>Ponsel</dt><dd>{{ $desa->ponsel_desa }}</dd></div>
                    <div><dt>Website</dt><dd>{{ $desa->website_desa }}</dd></div>
                </dl>
            </div>

            <!-- LOKASI -->
            <div class="bg-white rounded-2xl border p-6">
                <h3 class="font-bold mb-4">Lokasi Desa</h3>
                <dl class="space-y-2 text-sm">
                    <div><dt>Latitude</dt><dd>{{ $desa->latitude }}</dd></div>
                    <div><dt>Longitude</dt><dd>{{ $desa->longitude }}</dd></div>
                    <div>
                        <dt>Link Peta</dt>
                        <dd>
                            @if($desa->link_peta)
                                <a href="{{ $desa->link_peta }}" target="_blank" class="text-blue-600 underline">
                                    Lihat di Peta
                                </a>
                            @endif
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- GAMBAR KANTOR -->
            @if($desa->gambar_kantor)
            <div class="bg-white rounded-2xl border p-4">
                <img src="{{ asset('storage/'.$desa->gambar_kantor) }}" class="rounded-xl">
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
