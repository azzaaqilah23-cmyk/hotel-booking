<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Kamar</title>

    @vite(['resources/css/app.css'])
</head>

<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center px-4">

    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-xl p-10">

        <h1 class="text-4xl font-bold text-center mb-2">
            Booking Sekarang
        </h1>

        <p class="text-center text-gray-500 mb-8">
            Isi form berikut untuk melakukan pemesanan kamar
        </p>

        <form action="{{ route('booking.store') }}" method="POST">
            @csrf

            <div class="mb-5">
                <label class="font-semibold block mb-2">
                    Nama Lengkap
                </label>

                <input
                    type="text"
                    name="nama"
                    class="w-full border rounded-lg p-3"
                    placeholder="Masukkan nama lengkap">
            </div>

            <div class="mb-5">
                <label class="font-semibold block mb-2">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    class="w-full border rounded-lg p-3"
                    placeholder="Masukkan email">
            </div>

            <div class="mb-5">
                <label class="font-semibold block mb-2">
                    Pilih Kamar
                </label>

                <select
                    name="kamar"
                    class="w-full border rounded-lg p-3">

                    <option>Deluxe Room</option>
                    <option>Family Room</option>
                    <option>Suite Room</option>

                </select>
            </div>

            <div class="grid md:grid-cols-2 gap-5 mb-8">

                <div>
                    <label class="font-semibold block mb-2">
                        Check In
                    </label>

                    <input
                        type="date"
                        name="check_in"
                        class="w-full border rounded-lg p-3">
                </div>

                <div>
                    <label class="font-semibold block mb-2">
                        Check Out
                    </label>

                    <input
                        type="date"
                        name="check_out"
                        class="w-full border rounded-lg p-3">
                </div>

            </div>

            <button
                type="submit"
                class="w-full bg-blue-700 hover:bg-blue-800 text-white py-3 rounded-lg font-semibold">
                Booking Sekarang
            </button>

        </form>

    </div>

</div>

</body>
</html>