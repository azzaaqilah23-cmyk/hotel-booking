<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Blog</title>

    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto py-10">

    <div class="bg-white shadow rounded-lg p-8">

        <h1 class="text-3xl font-bold mb-8">
            Tambah Blog
        </h1>

        <form action="{{ route('admin.blog.store') }}" method="POST">

            @csrf

            <div class="mb-5">
                <label class="font-semibold">
                    Judul Blog
                </label>

                <input
                    type="text"
                    name="judul"
                    class="w-full border rounded-lg p-3 mt-2"
                    required>
            </div>

            <div class="mb-5">

                <label class="font-semibold">
                    Pilih Gambar
                </label>

                <select
                    name="gambar"
                    class="w-full border rounded-lg p-3 mt-2"
                    required>

                    <option value="">-- Pilih Gambar --</option>
                    <option value="hotel1.jpg">Hotel 1</option>
                    <option value="hotel2.jpg">Hotel 2</option>
                    <option value="hotel3.jpg">Hotel 3</option>
                    <option value="hotel4.jpg">Hotel 4</option>

                </select>

            </div>

            <div class="mb-5">

                <label class="font-semibold">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="8"
                    class="w-full border rounded-lg p-3 mt-2"
                    required></textarea>

            </div>

            <button
                type="submit"
                class="bg-blue-700 text-white px-6 py-3 rounded-lg hover:bg-blue-800">

                Simpan Blog

            </button>

        </form>

    </div>

</div>

</body>
</html>