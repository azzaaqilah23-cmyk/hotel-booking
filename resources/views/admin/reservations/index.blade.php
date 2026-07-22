<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Reservasi</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white p-6 flex flex-col">

        <h2 class="text-3xl font-bold mb-8">
            LuxStay
        </h2>

        <ul class="space-y-4">
            <li>
                <a href="/admin/dashboard">Dashboard</a>
            </li>

            <li>
                <a href="{{ route('admin.rooms')}}">
                    Kelola Kamar
                </a>
            </li>

            <li class="font-bold text-yellow-300">
                Reservasi
            </li>
        </ul>

        <div class="mt-auto">
            <a href="/admin/dashboard"
               class="block w-full bg-white text-blue-900 text-center py-3 rounded-lg font-semibold">
                Back
            </a>
        </div>

    </div>

    <!-- Content -->
    <div class="flex-1 p-8">

        <h1 class="text-3xl font-bold mb-6">
            Data Reservasi
        </h1>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="p-4">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Kamar</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($reservations as $reservation)

                    <tr class="border-b">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td>
                            {{ $reservation->nama }}
                        </td>

                        <td>
                            {{ $reservation->email }}
                        </td>

                        <td>
                            {{ $reservation->kamar }}
                        </td>

                        <td>
                            {{ $reservation->check_in }}
                        </td>

                        <td>
                            {{ $reservation->check_out }}
                        </td>

                        <td class="p-4">
    <form action="{{ route('reservations.status', $reservation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <select
                name="status"
                onchange="this.form.submit()"
                class="appearance-none cursor-pointer border rounded-lg px-3 py-2 font-semibold focus:outline-none
                @if($reservation->status == 'Pending')
                bg-yellow-100 text-yellow-700 border-yellow-300
                
                @elseif($reservation->status == 'Check In')
                bg-blue-100 text-blue-700 border-blue-300

                @elseif($reservation->status == 'Check Out')
                bg-purple-100 text-purple-700 border-purple-300

                @elseif($reservation->status == 'Selesai')
                bg-green-100 text-green-700 border-green-300
                @endif">

            <option value="Pending" {{ $reservation->status == 'Pending' ? 'selected' : '' }}>
                Pending
            </option>

            <option value="Check In" {{ $reservation->status == 'Check In' ? 'selected' : '' }}>
                Check In
            </option>

            <option value="Check Out" {{ $reservation->status == 'Check Out' ? 'selected' : '' }}>
                Check Out
            </option>

            <option value="Selesai" {{ $reservation->status == 'Selesai' ? 'selected' : '' }}>
                Selesai
            </option>

        </select>

    </form>
</td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center p-6 text-gray-500">
                            Belum ada data reservasi.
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