@extends('layouts.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="min-h-screen bg-orange-100 flex items-center justify-center py-10 px-4">
    <div class="w-full max-w-2xl bg-white shadow-2xl rounded-2xl p-8 transition-transform duration-300 hover:scale-[1.01]">
        <h1 class="text-4xl font-extrabold text-center text-orange-600 mb-8 drop-shadow-sm">
            🛒 Tambah Produk Baru
        </h1>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6 border-l-4 border-red-500">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Judul Produk -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Judul Produk</label>
                <input type="text" name="judul" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-400 focus:outline-none" placeholder="Masukkan judul produk" required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Deskripsi Singkat</label>
                <textarea name="deskripsi" rows="3" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-400 focus:outline-none" placeholder="Deskripsi produk" required></textarea>
            </div>

            <!-- Penjelasan -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Penjelasan Detail</label>
                <textarea name="penjelasan" rows="5" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-400 focus:outline-none" placeholder="Penjelasan produk secara detail" required></textarea>
            </div>

            <!-- Gambar Produk -->
            <div>
                <label class="block mb-2 font-semibold text-gray-700">Gambar Produk</label>
                <input type="file" name="gambar" id="gambar" accept="image/*" class="w-full border border-gray-300 rounded-lg p-3 focus:ring-2 focus:ring-orange-400 focus:outline-none" required>
                <div class="mt-4">
                    <img id="previewImage" class="hidden w-48 h-48 object-cover rounded-lg border-2 border-orange-300 shadow-md" alt="Preview Gambar Produk">
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="flex justify-between items-center mt-8">
                <a href="{{ route('admin.produk.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg transition-colors duration-200">← Kembali</a>
                <button type="submit" class="bg-orange-500 hover:bg-orange-600 text-white py-2 px-6 rounded-lg font-semibold shadow-md transition-all duration-300 hover:shadow-lg">
                    Simpan Produk
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const gambarInput = document.getElementById('gambar');
    const previewImage = document.getElementById('previewImage');

    gambarInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewImage.src = e.target.result;
                previewImage.classList.remove('hidden');
            }
            reader.readAsDataURL(file);
        } else {
            previewImage.src = '';
            previewImage.classList.add('hidden');
        }
    });
</script>
@endsection
