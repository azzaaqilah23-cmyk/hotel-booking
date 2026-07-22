<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rooms - LuxStay</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

<nav class="bg-white shadow px-10 py-5 flex justify-between items-center">

    <h1 class="text-3xl font-bold">
        LuxStay
    </h1>

    <ul class="flex gap-6">
            <li><a href="{{ route('home') }}" class="hover:text-blue-700">Home</a></li>
            <li><a href="{{ route('rooms.page') }}" class="hover:text-blue-700">Rooms</a></li>
            <li><a href="{{ route('blog.index') }}" class="hover:text-blue-700">Blog</a></li>
            <li><a href="{{ url('/weather') }}" class="hover:text-blue-700">Cuaca</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-blue-700">Contact</a></li>
            <li><a href="{{ route('login') }}" class="hover:text-blue-700">Login</a></li>
        </ul>

    </div>

</nav>

<section class="max-w-7xl mx-auto py-16 px-6">

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <div class="text-center mb-12">

        <h2 class="text-5xl font-bold mb-4">
            Kamar Kami
        </h2>

        <p class="text-gray-600">
            Pilihan kamar terbaik untuk kenyamanan Anda
        </p>

    </div>

    <div class="grid md:grid-cols-3 gap-8">

        @forelse($rooms as $room)

        <div class="bg-white rounded-xl shadow overflow-hidden">

            <img
                src="{{ asset('images/'.$room->gambar) }}"
                class="w-full h-60 object-cover"
                alt="{{ $room->nama_kamar }}">

            <div class="p-6">

                <h3 class="text-2xl font-bold mb-2">
                    {{ $room->nama_kamar }}
                </h3>

                <p class="text-gray-600 mb-4">
                    {{ $room->tipe }}
                </p>

                <p class="text-yellow-500 font-bold text-xl mb-4">
                    Rp {{ number_format($room->harga,0,',','.') }} / malam
                </p>

                <p class="mb-4">
                    <span class="px-3 py-1 rounded-full text-sm
                    {{ $room->status == 'Tersedia'
                        ? 'bg-green-100 text-green-700'
                        : 'bg-red-100 text-red-700' }}">
                        {{ $room->status }}
                    </span>
                </p>

                <a href="{{ route('booking') }}"
                   class="bg-yellow-500 text-white px-6 py-3 rounded-lg inline-block hover:bg-yellow-600">
                    Pesan Sekarang
                </a>

            </div>

        </div>

        @empty

        <div class="col-span-3 text-center py-10 text-gray-500">
            Belum ada data kamar.
        </div>

        @endforelse

    </div>

</section>

</body>
</html>