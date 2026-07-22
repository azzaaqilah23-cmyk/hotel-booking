<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kamar</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100">

<div class="min-h-screen flex items-center justify-center p-8">

    <div class="bg-white w-full max-w-5xl rounded-2xl shadow-lg p-8">

        <h1 class="text-4xl font-bold mb-2">
            Edit Kamar
        </h1>

        <p class="text-gray-500 mb-8">
            Perbarui data kamar hotel
        </p>

        <form action="{{ route('rooms.update', $room->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Nama Kamar
                </label>

                <input
                    type="text"
                    name="nama_kamar"
                    value="{{ $room->nama_kamar }}"
                    class="w-full border rounded-xl px-4 py-3"
                    required>
            </div>

            <div class="grid grid-cols-2 gap-6 mb-6">

                <div>
                    <label class="block font-semibold mb-2">
                        Tipe Kamar
                    </label>

                    <select
                        name="tipe"
                        class="w-full border rounded-xl px-4 py-3">

                        <option value="Standard"
                            {{ $room->tipe == 'Standard' ? 'selected' : '' }}>
                            Standard
                        </option>

                        <option value="Deluxe"
                            {{ $room->tipe == 'Deluxe' ? 'selected' : '' }}>
                            Deluxe
                        </option>

                        <option value="Suite"
                            {{ $room->tipe == 'Suite' ? 'selected' : '' }}>
                            Suite
                        </option>

                    </select>
                </div>

                <div>
                    <label class="block font-semibold mb-2">
                        Harga per Malam
                    </label>

                    <input
                        type="number"
                        name="harga"
                        value="{{ $room->harga }}"
                        class="w-full border rounded-xl px-4 py-3"
                        required>
                </div>

            </div>

            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Gambar Kamar
                </label>

                <select
                    name="gambar"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="hotel1.jpg"
                        {{ $room->gambar == 'hotel1.jpg' ? 'selected' : '' }}>
                        Deluxe
                    </option>

                    <option value="hotel2.jpg"
                        {{ $room->gambar == 'hotel2.jpg' ? 'selected' : '' }}>
                        Suite
                    </option>

                    <option value="hotel3.jpg"
                        {{ $room->gambar == 'hotel3.jpg' ? 'selected' : '' }}>
                        Family
                    </option>

                </select>

                @if($room->gambar)
                    <img src="{{ asset('images/'.$room->gambar) }}"
                         class="w-48 h-32 object-cover rounded-lg mt-4 border">
                @endif

            </div>
            
            <div class="mb-8">
                <label class="block font-semibold mb-2">
                    Status
                </label>

                <select
                    name="status"
                    class="w-full border rounded-xl px-4 py-3">

                    <option value="tersedia"
                        {{ $room->status == 'tersedia' ? 'selected' : '' }}>
                        Tersedia
                    </option>

                    <option value="terisi"
                        {{ $room->status == 'terisi' ? 'selected' : '' }}>
                        Terisi
                    </option>

                </select>
            </div>

            <div class="flex justify-end gap-4">

                <a href="{{route('admin.rooms') }}"
                   class="bg-gray-300 px-6 py-3 rounded-xl">
                    Batal
                </a>

                <button
                    type="submit"
                    class="bg-yellow-400 hover:bg-yellow-500 px-6 py-3 rounded-xl font-bold">
                    Update
                </button>

            </div>

        </form>

    </div>

</div>

</body>
</html>

