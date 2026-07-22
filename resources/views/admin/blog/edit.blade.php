<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog</title>

    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">

<div class="max-w-3xl mx-auto py-10">

    <div class="bg-white shadow rounded-lg p-8">

        <h1 class="text-3xl font-bold mb-8">
            Edit Blog
        </h1>

        <form action="{{ route('admin.blog.update',$blog->id) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="mb-5">

                <label class="font-semibold">
                    Judul Blog
                </label>

                <input
                    type="text"
                    name="judul"
                    value="{{ $blog->judul }}"
                    class="w-full border rounded-lg p-3 mt-2">

            </div>

            <div class="mb-5">

                <label class="font-semibold">
                    Gambar
                </label>

                <select
                    name="gambar"
                    class="w-full border rounded-lg p-3 mt-2">

                    <option value="hotel1.jpg"
                        {{ $blog->gambar=='hotel1.jpg' ? 'selected' : '' }}>
                        Hotel 1
                    </option>

                    <option value="hotel2.jpg"
                        {{ $blog->gambar=='hotel2.jpg' ? 'selected' : '' }}>
                        Hotel 2
                    </option>

                    <option value="hotel3.jpg"
                        {{ $blog->gambar=='hotel3.jpg' ? 'selected' : '' }}>
                        Hotel 3
                    </option>

                    <option value="hotel4.jpg"
                        {{ $blog->gambar=='hotel4.jpg' ? 'selected' : '' }}>
                        Hotel 4
                    </option>

                </select>

            </div>

            <div class="mb-5">

                <img src="{{ asset('images/'.$blog->gambar) }}"
                     class="w-72 rounded-lg">

            </div>

            <div class="mb-5">

                <label class="font-semibold">
                    Deskripsi
                </label>

                <textarea
                    name="deskripsi"
                    rows="8"
                    class="w-full border rounded-lg p-3 mt-2">{{ $blog->deskripsi }}</textarea>

            </div>

            <button
                class="bg-blue-700 text-white px-6 py-3 rounded-lg">
                Update Blog
            </button>

        </form>

    </div>

</div>

</body>
</html>