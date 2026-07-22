<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Blog LuxStay</title>

    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">
<nav class="border-b p-4 bg-white">
    <div class="flex justify-between items-center max-w-7xl mx-auto">

        <h1 class="font-bold text-2xl">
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

<div class="max-w-7xl mx-auto py-12 px-6">

    <h1 class="text-5xl font-bold text-center mb-3">
        Blog LuxStay
    </h1>

    <p class="text-center text-gray-500 mb-12">
        Temukan informasi mengenai tipe kamar terbaik di LuxStay.
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        @forelse($blogs as $blog)

        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition duration-300">

            <img
                src="{{ asset('images/'.$blog->gambar) }}"
                alt="{{ $blog->judul }}"
                class="w-full h-56 object-cover"
            >

            <div class="p-6">

                <h2 class="text-2xl font-bold text-center mb-4">
                    {{ $blog->judul }}
                </h2>

                <p class="text-gray-700 leading-7 text-justify whitespace-pre-line">
                    {{ $blog->deskripsi }}
                </p>

            </div>

        </div>

        @empty

        <div class="col-span-3 bg-white rounded-xl shadow-lg p-8 text-center">

            <p class="text-gray-500">
                Belum ada blog yang ditambahkan.
            </p>

        </div>

        @endforelse

    </div>

</div>

</body>
</html>