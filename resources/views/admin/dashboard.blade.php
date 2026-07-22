<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard LuxStay</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white flex flex-col">

        <div class="p-6 border-b border-blue-800">
            <h2 class="text-3xl font-bold">LuxStay</h2>

            <p class="text-sm text-gray-300">
                {{ Auth::user()->role == 'admin' ? 'Admin Panel' : 'User Panel' }}
            </p>
        </div>

        <nav class="flex-1 p-4">
            <ul class="space-y-3">

                <li>
                    @if(Auth::user()->role == 'admin')
                        <a href="{{ route('admin.dashboard') }}"
                           class="block p-3 rounded-lg hover:bg-blue-800">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('user.dashboard') }}"
                           class="block p-3 rounded-lg hover:bg-blue-800">
                            Dashboard
                        </a>
                    @endif
                </li>

                @if(Auth::user()->role == 'admin')

                <li>
                    <a href="{{ route('admin.rooms') }}"
                       class="block p-3 rounded-lg hover:bg-blue-800">
                        Kelola Kamar
                    </a>
                </li>

                <li>
                    <a href="{{ route('reservations.index') }}"
                       class="block p-3 rounded-lg hover:bg-blue-800">
                        Reservasi
                    </a>
                </li>

                @endif

                <li>
                    <a href="{{ route('blog.index') }}"
                       class="block p-3 rounded-lg hover:bg-blue-800">
                       Blog
                    </a>
                </li>

                @if(Auth::user()->role == 'admin')

                <li>
                    <a href="{{ route('admin.blog') }}"
                       class="block p-3 rounded-lg hover:bg-blue-800">
                        Daftar Blog
                    </a>
                </li>

                @endif

            </ul>
        </nav>

        <div class="p-4">

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button
                    class="w-full bg-red-500 hover:bg-red-600 p-3 rounded-lg">
                    Logout
                </button>

            </form>

        </div>

    </div>

    <!-- Content -->
    <div class="flex-1 p-8">

        <h1 class="text-3xl font-bold mb-6">
            Dashboard {{ Auth::user()->role == 'admin' ? 'Admin' : 'User' }}
        </h1>

        @if(Auth::user()->role == 'admin')

        <!-- Card -->
        <div class="grid grid-cols-2 gap-6 mb-8">

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500">Total Kamar</h3>
                <p class="text-3xl font-bold text-blue-700">
                    {{ $totalKamar }}
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow">
                <h3 class="text-gray-500">Total Reservasi</h3>
                <p class="text-3xl font-bold text-green-600">
                    {{ $totalReservasi }}
                </p>
            </div>

        </div>

        <!-- Reservasi -->
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-xl font-bold mb-4">
                Reservasi Terbaru
            </h2>

            <table class="w-full">

                <thead>
                    <tr class="bg-blue-900 text-white">
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Nama</th>
                        <th class="p-3 text-left">Kamar</th>
                        <th class="p-3 text-left">Status</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($reservations as $reservation)

                    <tr class="border-b">

                        <td class="p-3">{{ $reservation->id }}</td>

                        <td class="p-3">{{ $reservation->nama }}</td>

                        <td class="p-3">{{ $reservation->kamar }}</td>

                        <td class="p-3">{{ $reservation->status }}</td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center p-5 text-gray-500">
                            Belum ada reservasi.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        @else

        <!-- Dashboard User -->
        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-2xl font-bold mb-3">
                Selamat Datang, {{ Auth::user()->name }}
            </h2>

            <p class="text-gray-600">
                Selamat datang di Dashboard LuxStay.
                Silakan melihat informasi hotel melalui menu <b>Blog</b>.
            </p>

        </div>

        @endif

    </div>

</div>

</body>
</html>