<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Blog</title>

    @vite(['resources/css/app.css'])

    @php
        use Illuminate\Support\Str;
    @endphp
</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto py-10 px-6">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            Daftar Blog
        </h1>
        

        <a href="{{ route('admin.blog.create') }}"
           class="bg-blue-700 text-white px-5 py-3 rounded-lg hover:bg-blue-800 transition">
            + Tambah Blog
        </a>

    </div>

    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

        <table class="w-full">

            <thead class="bg-blue-900 text-white">
                <tr>
                    <th class="p-4 w-16">No</th>
                    <th class="p-4 w-48">Gambar</th>
                    <th class="p-4 w-52">Judul</th>
                    <th class="p-4">Deskripsi</th>
                    <th class="p-4 w-52 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($blogs as $blog)

                <tr class="border-b hover:bg-gray-50">

                    <td class="p-4 text-center">
                        {{ $loop->iteration }}
                    </td>

                    <td class="p-4">
                        <img src="{{ asset('images/'.$blog->gambar) }}"
                             class="w-40 h-28 object-cover rounded-lg mx-auto">
                    </td>

                    <td class="p-4 font-semibold align-top">
                        {{ $blog->judul }}
                    </td>

                    <td class="p-4 text-gray-700 align-top">
                        {{ Str::limit($blog->deskripsi, 150) }}
                    </td>

                    <td class="p-4">

                        <div class="flex justify-center gap-3">

                            <a href="{{ route('admin.blog.edit', $blog->id) }}"
                               class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded-lg transition">
                                Edit
                            </a>

                            <form action="{{ route('admin.blog.destroy', $blog->id) }}"
                                  method="POST">

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Yakin ingin menghapus blog ini?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg transition">
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="5" class="text-center py-10 text-gray-500">
                        Belum ada blog.
                    </td>
                </tr>

            @endforelse

            </tbody>

        </table>

    </div>
     <div class="flex justify-center mt-8">
        <a href="{{ route('admin.dashboard') }}"
           class="bg-blue-900 hover:bg-blue-800 text-white font-semibold px-6 py-3 rounded-lg shadow transition">
           Back
      </a>
    </div>

</div>

</body>
</html>
