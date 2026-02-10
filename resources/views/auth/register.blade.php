<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">

    <div class="w-full max-w-md bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-center mb-6">
            Registrasi Admin Desa
        </h1>

        {{-- error --}}
        @if ($errors->any())
            <div class="mb-4 text-red-600 text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ url('/register') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium">
                    Nama Lengkap
                </label>
                <input type="text" name="nama"
                    value="{{ old('nama') }}"
                    required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            </div>

            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium">
                    Email
                </label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            </div>

            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium">
                    Password
                </label>
                <input type="password" name="password"
                    required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            </div>

            <div class="mb-6">
                <label class="block mb-1 text-sm font-medium">
                    Konfirmasi Password
                </label>
                <input type="password" name="password_confirmation"
                    required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            </div>

            <button type="submit"
                class="w-full bg-green-600 hover:bg-green-700 text-white py-2 rounded">
                Daftarkan Admin
            </button>
        </form>
    </div>

</body>
</html>
