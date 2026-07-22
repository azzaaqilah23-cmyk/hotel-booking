<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Kamar</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-blue-900 text-white p-6 flex flex-col min-h-screen">

        <h2 class="text-3xl font-bold mb-8">
            LuxStay
        </h2>

        <ul class="space-y-4">
            <li>
                <a href="{{ route('admin.dashboard') }}">
                    Dashboard
                </a>
            </li>

            <li class="font-bold text-yellow-300">
                Kelola Kamar
            </li>
        </ul>

        <div class="mt-auto">
            <a href="{{ route('admin.dashboard') }}"
               class="block w-full bg-white text-blue-900 text-center py-3 rounded-lg font-semibold hover:bg-gray-200">
                Back
            </a>
        </div>

    </div>

    <!-- Content -->
    <div class="flex-1 p-8">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-3xl font-bold">
                Data Kamar Hotel
            </h1>

            <a href="{{ route('rooms.create') }}"
               class="bg-yellow-400 hover:bg-yellow-500 px-4 py-2 rounded-lg font-semibold">
                + Tambah Kamar
            </a>

        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full">

                <thead class="bg-blue-900 text-white">
                    <tr>
                        <th class="p-4">No</th>
                        <th class="p-4">Gambar</th>
                        <th class="p-4">Nama Kamar</th>
                        <th class="p-4">Tipe</th>
                        <th class="p-4">Harga</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>

                <tbody>

                @forelse($rooms as $room)

                    <tr class="border-b">

                        <td class="p-4">
                            {{ $loop->iteration }}
                        </td>

                        <td class="p-4">
                            <img src="{{ asset('images/'.$room->gambar) }}"
                                 class="w-24 h-16 object-cover rounded"
                                 alt="{{ $room->nama_kamar }}">
                        </td>

                        <td class="p-4">
                            {{ $room->nama_kamar }}
                        </td>

                        <td class="p-4">
                            {{ $room->tipe }}
                        </td>

                        <td class="p-4">
                            Rp {{ number_format($room->harga,0,',','.') }}
                        </td>

                        <td class="p-4">

                            @if($room->status == 'Tersedia')

                                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                                    {{ $room->status }}
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                                    {{ $room->status }}
                                </span>

                            @endif

                        </td>

                        <td class="p-4">

                            <div class="flex gap-2">

                                <a href="{{ route('rooms.edit',$room->id) }}"
                                   class="bg-yellow-400 hover:bg-yellow-500 px-3 py-1 rounded font-semibold">
                                    Edit
                                </a>

                                <form action="{{ route('rooms.destroy',$room->id) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        onclick="return confirm('Yakin ingin menghapus kamar ini?')"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded font-semibold">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="7" class="text-center py-8 text-gray-500">
                            Belum ada data kamar.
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