<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Kamar</title>

    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">

<div class="max-w-5xl mx-auto py-10">

    <div class="bg-white rounded-2xl shadow-lg p-8">

        <h1 class="text-3xl font-bold mb-2">
            Tambah Kamar
        </h1>

        <p class="text-gray-500 mb-8">
            Tambahkan data kamar baru ke sistem
        </p>

        <form action="{{ route('rooms.store') }}" method="POST">
            @csrf

            <!-- Nama Kamar -->
            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Nama Kamar
                </label>

                <input
                    type="text"
                    name="nama_kamar"
                    class="w-full border rounded-lg p-3"
                    placeholder="Contoh: Deluxe Room"
                    required>
            </div>

            <!-- Tipe & Harga -->
            <div class="grid md:grid-cols-2 gap-6 mb-6">

                <div>
                    <label class="block font-semibold mb-2">
                        Tipe Kamar
                    </label>

                    <select
                        name="tipe"
                        class="w-full border rounded-lg p-3">

                        <option value="Family">Family</option>
                        <option value="Deluxe">Deluxe</option>
                        <option value="Suite">Suite</option>

                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Harga per Malam
                    </label>

                    <input
                        type="number"
                        name="harga"
                        class="w-full border rounded-lg p-3"
                        placeholder="500000"
                        required>
                </div>

            </div>

            <!-- Gambar -->
            <div class="mb-6">

                <label class="block font-semibold mb-2">
                    Gambar Kamar
                </label>

                <select
                    name="gambar"
                    class="w-full border rounded-lg p-3">

                    <option value="hotel1.jpg">Hotel 1</option>
                    <option value="hotel2.jpg">Hotel 2</option>
                    <option value="hotel3.jpg">Hotel 3</option>

                </select>

            </div>

            <!-- Status -->
            <div class="mb-6">

                <label class="block font-semibold mb-2">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-lg p-3">

                    <option value="Tersedia">
                        Tersedia
                    </option>

                    <option value="Tidak Tersedia">
                        Tidak Tersedia
                    </option>

                </select>

            </div>

            <div class="flex justify-end gap-3">

                <a href="{{ route('admin.rooms') }}"
                   class="bg-gray-300 hover:bg-gray-400 px-5 py-3 rounded-lg font-semibold">
                    Batal
                </a>

                <button
                    type="submit"
                    class="bg-yellow-400 hover:bg-yellow-500 px-6 py-3 rounded-lg font-bold">
                    Simpan
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>