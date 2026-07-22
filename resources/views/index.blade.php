<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LuxStay</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>

<nav class="border-b p-4 bg-white">
    <div class="flex justify-between items-center max-w-7xl mx-auto">

        <h1 class="font-bold text-2xl">
            LuxStay
        </h1>

        <ul class="flex gap-6">
            <li><a href="/" class="hover:text-blue-700">Home</a></li>
            <li><a href="{{ route('rooms.page') }}" class="hover:text-blue-700">Rooms</a></li>
            <li><a href="{{ route('blog.index') }}" class="hover:text-blue-700">Blog</a></li>
            <li><a href="{{ route('weather') }}" class="hover:text-blue-700">Cuaca</a></li>
            <li><a href="{{ route('contact') }}" class="hover:text-blue-700">Contact</a></li>
            <li><a href="{{ route('login') }}" class="hover:text-blue-700">Login</a></li>
        </ul>

    </div>
</nav>

<section class="relative h-screen flex items-center justify-center">

    <div class="absolute inset-0">
        <img
            src="{{ asset('images/hotel.jpg') }}"
            class="w-full h-full object-cover"
            alt="Hotel">
    </div>

    <div class="absolute inset-0 bg-black/50"></div>

    <div class="relative text-center text-white px-6">

        <h1 class="text-6xl font-bold mb-4">
            TEMUKAN HOTEL <br>
            IMPIANMU
        </h1>

        <p class="text-xl mb-8">
            Nikmati pengalaman menginap terbaik
            dengan harga terbaik hanya di LuxStay.
        </p>

    </div>

</section>

<section class="-mt-16 relative z-10">
    <div class="max-w-6xl mx-auto bg-white rounded-2xl shadow-xl p-6">

        <form action="{{ route('rooms.page') }}" method="GET">

            <div class="grid md:grid-cols-4 gap-4">

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        Check In
                    </label>

                    <input
                        type="date"
                        name="check_in"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        Check Out
                    </label>

                    <input
                        type="date"
                        name="check_out"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold mb-2">
                        Tamu
                    </label>

                    <select
                        name="guest"
                        class="w-full border rounded-lg p-3">

                        <option value="1">1 Tamu</option>
                        <option value="2">2 Tamu</option>
                        <option value="3">3 Tamu</option>
                        <option value="4">4 Tamu</option>

                    </select>
                </div>

                <div class="flex items-end">

                    <button
                        type="submit"
                        class="w-full bg-blue-700 text-white p-3 rounded-lg font-semibold hover:bg-blue-800">
                        Cari Hotel
                    </button>

                </div>

            </div>

        </form>

    </div>
</section>

<section id="rooms" class="py-20">

    <div class="max-w-7xl mx-auto px-6">

        <h2 class="text-4xl font-bold text-center mb-3">
            Hotel Populer
        </h2>

        <p class="text-center text-gray-500 mb-12">
            Pilihan hotel terbaik untuk liburan Anda
        </p>

        <div class="grid md:grid-cols-3 gap-8">

            @forelse($rooms as $room)

                <div class="bg-white rounded-xl shadow-lg overflow-hidden">

                    <img
                        src="{{ asset('images/'.$room->gambar) }}"
                        class="w-full h-60 object-cover">

                    <div class="p-5">

                        <h3 class="text-xl font-bold">
                            {{ $room->nama_kamar }}
                        </h3>

                        <p class="text-gray-500 my-3">
                            {{ $room->tipe }}
                        </p>

                        <p class="font-bold text-blue-700 text-lg">
                            Rp {{ number_format($room->harga,0,',','.') }} / malam
                        </p>

                    </div>

                </div>

            @empty

                <div class="col-span-3 text-center text-gray-500 py-10">
                    Belum ada data kamar.
                </div>

            @endforelse

        </div>

    </div>

</section>

</body>
</html>