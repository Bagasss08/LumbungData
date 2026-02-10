<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Sistem</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
</head>
<body class="min-h-screen flex items-center justify-center bg-slate-100">

    <div class="w-full max-w-md bg-white rounded-lg shadow p-6">
        <h1 class="text-2xl font-bold text-center mb-6">
            Login Sistem Desa
        </h1>

        {{-- pesan sukses --}}
        @if (session('success'))
            <div class="mb-4 text-green-600 text-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- error --}}
        @if ($errors->any())
            <div class="mb-4 text-red-600 text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ url('/login') }}">
            @csrf

            <div class="mb-4">
                <label class="block mb-1 text-sm font-medium">
                    Email
                </label>
                <input type="email" name="email"
                    value="{{ old('email') }}"
                    required autofocus
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            </div>

            <div class="mb-6">
                <label class="block mb-1 text-sm font-medium">
                    Password
                </label>
                <input type="password" name="password"
                    required
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring">
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">
                Login
            </button>
        </form>
    </div>

</body>
</html>
