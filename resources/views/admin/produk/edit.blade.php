@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-orange-500 to-orange-600 py-12 px-4 flex justify-center items-center">
    <div class="w-full max-w-3xl bg-white rounded-2xl shadow-2xl p-10 relative overflow-hidden">
        <!-- Aksen Lingkaran -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-orange-400 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-orange-300 rounded-full opacity-20 blur-3xl"></div>

        <h1 class="text-4xl font-extrabold text-center text-blue-700 mb-10 drop-shadow-md">✏️ Edit Produk</h1>

        <form action="{{ route('admin.produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Judul -->
            <div>
                <label for="judul" class="block text-gray-700 font-semibold mb-2">Judul Produk</label>
                <input type="text" name="judul" id="judul"
                       value="{{ old('judul', $produk->judul) }}"
                       class="w-full border border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 rounded-lg px-4 py-2 transition-all duration-200"
                       placeholder="Masukkan judul produk..." required>
            </div>

            <!-- Deskripsi -->
            <div>
                <label for="deskripsi" class="block text-gray-700 font-semibold mb-2">Deskripsi Singkat</label>
                <textarea name="deskripsi" id="deskripsi" rows="3"
                          class="w-full border border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 rounded-lg px-4 py-2 transition-all duration-200"
                          placeholder="Tuliskan deskripsi produk..." required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
            </div>

            <!-- Penjelasan -->
            <div>
                <label for="penjelasan" class="block text-gray-700 font-semibold mb-2">Penjelasan Lengkap</label>
                <textarea name="penjelasan" id="penjelasan" rows="4"
                          class="w-full border border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 rounded-lg px-4 py-2 transition-all duration-200"
                          placeholder="Tuliskan penjelasan detail produk..." required>{{ old('penjelasan', $produk->penjelasan) }}</textarea>
            </div>

            <!-- Gambar Lama -->
            <div>
                <label class="block text-gray-700 font-semibold mb-2">Gambar Saat Ini</label>
                @if($produk->gambar)
                    <div class="relative group w-48 h-48">
                        <img id="currentImage" src="{{ asset('images/' . $produk->gambar) }}?{{ time() }}" 
                             alt="Gambar Produk" 
                             class="w-48 h-48 object-cover rounded-lg border shadow-sm transition-transform duration-300 group-hover:scale-105">
                        <span class="absolute bottom-2 left-1/2 -translate-x-1/2 text-xs bg-black bg-opacity-60 text-white px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            Gambar saat ini
                        </span>
                    </div>
                @else
                    <p class="text-gray-500 italic">Belum ada gambar yang diunggah.</p>
                @endif
            </div>

            <!-- Upload Gambar Baru -->
            <div>
                <label for="gambar" class="block text-gray-700 font-semibold mb-2">
                    {{ $produk->gambar ? 'Ganti Gambar (opsional)' : 'Unggah Gambar (wajib)' }}
                </label>
                <input type="file" name="gambar" id="gambar" 
                       class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-orange-500 file:text-white hover:file:bg-orange-600 transition-all duration-200"
                       @if(!$produk->gambar) required @endif>

                <!-- Preview Gambar Baru -->
                <div class="mt-4">
                    <img id="previewImage" class="w-48 h-48 object-cover rounded-lg border hidden shadow-md">
                </div>
            </div>

            <!-- Tombol -->
            <div class="flex justify-between items-center pt-4">
                <a href="{{ route('admin.produk.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white py-2 px-4 rounded-lg font-medium transition-colors duration-200">
                    ← Kembali
                </a>

                <button type="submit"
                        class="bg-orange-500 hover:bg-orange-600 text-white py-2 px-6 rounded-lg font-semibold shadow-md transition-all duration-200 transform hover:scale-105">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Script Preview Gambar -->
<script>
    const gambarInput = document.getElementById('gambar');
    const previewImage = document.getElementById('previewImage');

    gambarInput.addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                previewImage.src = e.target.result;
                previewImage.classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        } else {
            previewImage.src = '';
            previewImage.classList.add('hidden');
        }
    });
</script>
@endsection
