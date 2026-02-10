@extends('layouts.admin')

@section('title', 'Pengaturan Surat')

@section('content')
<div class="min-h-screen bg-slate-100 p-6">
    <div class="max-w-7xl mx-auto">

        <!-- HEADER -->
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-800">Pengaturan Surat</h1>
                <p class="text-sm text-slate-500">Konfigurasi template dan pengaturan surat</p>
            </div>

            <button onclick="openModal()" 
                class="px-4 py-2 bg-emerald-600 text-white text-sm rounded-xl">
                + Tambah Template
            </button>
        </div>

        <!-- TABLE -->
        <div class="bg-white rounded-2xl shadow border overflow-hidden">
            <div class="p-6">

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b bg-slate-50">
                                <th class="py-3 px-4 text-left">Versi</th>
                                <th class="py-3 px-4 text-left">Bahasa</th>
                                <th class="py-3 px-4 text-left">Tanggal</th>
                                <th class="py-3 px-4 text-left">Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($templates as $t)
                                <tr class="border-b hover:bg-slate-50">

                                    <td class="py-3 px-4">
                                        {{ $t->versi_template }}
                                    </td>

                                    <td class="py-3 px-4">
                                        {{ $t->bahasa }}
                                    </td>

                                    <td class="py-3 px-4">
                                        {{ \Carbon\Carbon::parse($t->tanggal_penetapan)->format('d-m-Y') }}
                                    </td>

                                    <td class="py-3 px-4">
                                        @if($t->status_berlaku == 1)
                                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3 px-4 text-center">
                                        <form method="POST"
                                            action="{{ route('admin.layanan-surat.destroyTemplate', $t->id) }}"
                                            onsubmit="return confirm('Yakin hapus?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline text-sm">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-4 text-center text-slate-500">
                                        Belum ada template surat
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>

    </div>
</div>


<!-- MODAL -->
<div id="modal" class="fixed inset-0 bg-black bg-opacity-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full p-6">

            <h3 class="text-lg font-bold mb-4">Tambah Template Surat</h3>

            <form method="POST" action="{{ route('admin.layanan-surat.storeTemplate') }}">
                @csrf

                <div class="space-y-4">

                    <div>
                        <label class="text-sm">Jenis Surat ID</label>
                        <input type="number" name="jenis_surat_id" required
                            class="w-full border px-3 py-2 rounded-lg">
                    </div>

                    <div>
                        <label class="text-sm">Versi Template</label>
                        <input type="text" name="versi_template" required
                            class="w-full border px-3 py-2 rounded-lg">
                    </div>

                    <div>
                        <label class="text-sm">Bahasa</label>
                        <input type="text" name="bahasa" required
                            class="w-full border px-3 py-2 rounded-lg">
                    </div>

                    <div>
                        <label class="text-sm">Isi Template</label>
                        <textarea name="isi_template" rows="5" required
                            class="w-full border px-3 py-2 rounded-lg"
                            placeholder="Gunakan placeholder seperti @{{nama}}, @{{nik}}, @{{alamat}}">
                        </textarea>
                    </div>

                    <div>
                        <label class="text-sm">Tanggal Penetapan</label>
                        <input type="date" name="tanggal_penetapan" required
                            class="w-full border px-3 py-2 rounded-lg">
                    </div>

                    <div class="flex items-center">
                        <input type="checkbox" name="status_berlaku" value="1" class="mr-2">
                        <span class="text-sm">Aktifkan template</span>
                    </div>

                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeModal()" class="text-gray-600">
                        Batal
                    </button>
                    <button type="submit" class="bg-emerald-600 text-white px-4 py-2 rounded-lg">
                        Simpan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modal').classList.remove('hidden');
}
function closeModal() {
    document.getElementById('modal').classList.add('hidden');
}
</script>

@endsection
