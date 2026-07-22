<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact - LuxStay</title>

    @vite(['resources/css/app.css'])

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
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

<section class="max-w-6xl mx-auto py-16 px-6">

    <div class="text-center mb-12">

        <h2 class="text-5xl font-bold mb-4">
            Contact Us
        </h2>

        <p class="text-gray-600">
            Hubungi LuxStay untuk reservasi atau informasi lebih lanjut.
        </p>

    </div>

    <div class="flex items-center mb-6">

        <div class="bg-yellow-500 w-12 h-12 rounded-full flex items-center justify-center text-white text-xl">
            <i class="fas fa-hotel"></i>
        </div>

        <h2 class="text-3xl font-bold text-blue-900 ml-4">
            Informasi Hotel
        </h2>

    </div>

    <div class="bg-white rounded-2xl shadow-lg overflow-hidden mb-12">

        <div class="flex items-center gap-6 p-6 border-b">

            <div class="w-14 h-14 rounded-full bg-blue-900 flex items-center justify-center text-yellow-400 text-xl">
                <i class="fas fa-map-marker-alt"></i>
            </div>

            <div>
                <h3 class="font-bold">Alamat</h3>
                <p class="text-gray-600">
                    Jl. Merdeka No.15, Malang,<br>
                    Jawa Timur, Indonesia
                </p>
            </div>

        </div>

        <div class="flex items-center gap-6 p-6 border-b">

            <div class="w-14 h-14 rounded-full bg-blue-900 flex items-center justify-center text-yellow-400 text-xl">
                <i class="fas fa-phone"></i>
            </div>

            <div>
                <h3 class="font-bold">Telepon</h3>
                <p class="text-gray-600">
                    +62 812-3456-7890
                </p>
            </div>

        </div>

        <div class="flex items-center gap-6 p-6 border-b">

            <div class="w-14 h-14 rounded-full bg-blue-900 flex items-center justify-center text-yellow-400 text-xl">
                <i class="fas fa-envelope"></i>
            </div>

            <div>
                <h3 class="font-bold">Email</h3>
                <p class="text-gray-600">
                    info@luxstay.com
                </p>
            </div>

        </div>

        <div class="flex items-center gap-6 p-6">

            <div class="w-14 h-14 rounded-full bg-blue-900 flex items-center justify-center text-yellow-400 text-xl">
                <i class="fas fa-clock"></i>
            </div>

            <div>
                <h3 class="font-bold">Jam Operasional</h3>
                <p class="text-gray-600">
                    24 Jam Setiap Hari
                </p>
            </div>

        </div>

    </div>

    <div class="flex items-center mb-6">

        <div class="bg-yellow-500 w-12 h-12 rounded-full flex items-center justify-center text-white text-xl">
            <i class="fas fa-users"></i>
        </div>

        <h2 class="text-3xl font-bold text-blue-900 ml-4">
            Ikuti Kami
        </h2>

    </div>

    <div class="grid md:grid-cols-4 gap-6">

        <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <i class="fab fa-instagram text-pink-600 text-5xl mb-4"></i>
            <h3 class="font-bold text-lg">Instagram</h3>
            <p class="text-gray-500">@luxstay.hotel</p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <i class="fab fa-facebook text-blue-600 text-5xl mb-4"></i>
            <h3 class="font-bold text-lg">Facebook</h3>
            <p class="text-gray-500">LuxStay Hotel</p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <i class="fab fa-whatsapp text-green-500 text-5xl mb-4"></i>
            <h3 class="font-bold text-lg">WhatsApp</h3>
            <p class="text-gray-500">+62 812-3456-7890</p>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 text-center hover:shadow-xl transition">
            <i class="fab fa-tiktok text-black text-5xl mb-4"></i>
            <h3 class="font-bold text-lg">TikTok</h3>
            <p class="text-gray-500">@luxstay.hotel</p>
        </div>

    </div>

</section>

</body>
</html>