<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User LuxStay</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white flex flex-col">

        <div class="p-6 border-b border-blue-800">
            <h2 class="text-3xl font-bold">LuxStay</h2>
            <p class="text-sm text-gray-300">User Panel</p>
        </div>

        <nav class="flex-1 p-4">
            <ul class="space-y-3">

                <li>
                    <a href="{{ route('user.dashboard') }}"
                       class="block p-3 rounded-lg hover:bg-blue-800">
                        Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('blog.index') }}"
                       class="block p-3 rounded-lg hover:bg-blue-800">
                        Blog
                    </a>
                </li>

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
            Dashboard User
        </h1>

        <div class="bg-white rounded-xl shadow p-6">

            <h2 class="text-2xl font-bold mb-3">
                Selamat Datang, {{ Auth::user()->name }} 👋
            </h2>

            <p class="text-gray-600 mb-6">
                Berikut adalah riwayat reservasi Anda.
            </p>

            <table class="w-full">

                <thead>
                    <tr class="bg-blue-900 text-white">
                        <th class="p-3">No</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Kamar</th>
                        <th class="p-3">Check In</th>
                        <th class="p-3">Check Out</th>
                        <th class="p-3">Status</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($reservations as $reservation)

                    <tr class="border-b text-center hover:bg-gray-50">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $reservation->nama }}</td>
                        <td class="p-3">{{ $reservation->kamar }}</td>
                        <td class="p-3">{{ $reservation->check_in }}</td>
                        <td class="p-3">{{ $reservation->check_out }}</td>
                        <td class="p-3">{{ $reservation->status }}</td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="6" class="text-center p-5 text-gray-500">
                            Belum ada riwayat reservasi.
                        </td>
                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>