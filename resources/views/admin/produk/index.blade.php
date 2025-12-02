@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-orange-500 to-orange-600 py-12 px-4 flex justify-center items-start">
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-2xl p-10 relative overflow-hidden">
        <!-- Aksen Lingkaran -->
        <div class="absolute -top-10 -right-10 w-40 h-40 bg-orange-400 rounded-full opacity-20 blur-3xl"></div>
        <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-orange-300 rounded-full opacity-20 blur-3xl"></div>

        <!-- Header Admin -->
        <div class="flex justify-between items-center mb-8 relative z-10">
            <div class="text-lg font-semibold text-gray-800">
                👋 Halo, <span class="text-orange-600">{{ Auth::guard('admin')->user()->name ?? 'Admin' }}</span>
            </div>
            <form action="{{ route('admin.logout') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200 shadow-sm hover:shadow-md">
                    Logout
                </button>
            </form>
        </div>

        <h1 class="text-4xl font-extrabold text-center text-blue-700 mb-10 drop-shadow-md">📦 Kelola Menu</h1>

        <!-- Flash Message -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <!-- Tombol Tambah & Pencarian -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <a href="{{ route('admin.produk.create') }}"
               class="bg-orange-500 hover:bg-orange-600 text-white font-semibold px-5 py-2.5 rounded-lg shadow-md transition-all duration-200 transform hover:scale-105">
                + Tambah Produk
            </a>

            <!-- Form Pencarian -->
            <form action="{{ route('admin.produk.index') }}" method="GET" class="flex space-x-2">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari produk..."
                       class="border border-gray-300 focus:border-orange-500 focus:ring focus:ring-orange-200 rounded-lg px-3 py-2 transition-all duration-200">
                <button type="submit"
                        class="bg-gray-700 hover:bg-gray-800 text-white px-4 py-2 rounded-lg font-medium transition-all duration-200">
                    Cari
                </button>
            </form>
        </div>

        <!-- Tabel Produk -->
        <div class="overflow-x-auto bg-white border border-gray-200 rounded-lg shadow-sm">
            <table class="w-full text-sm text-gray-700">
                <thead class="bg-orange-100 text-gray-800">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">ID</th>
                        <th class="px-4 py-3 text-left font-semibold">Foto</th>
                        <th class="px-4 py-3 text-left font-semibold">Judul</th>
                        <th class="px-4 py-3 text-left font-semibold">Deskripsi</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($produks as $produk)
                    <tr class="hover:bg-orange-50 transition-colors duration-200">
                        <td class="px-4 py-3 font-medium">{{ $produk->id }}</td>
                        <td class="px-4 py-3">
                            @if($produk->gambar)
                                <img src="{{ asset('images/' . $produk->gambar) }}" alt="{{ $produk->judul }}"
                                     class="w-16 h-16 object-cover rounded-lg border hover:scale-110 transition-transform duration-300 shadow-sm">
                            @else
                                <span class="text-gray-400 italic">-</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold">{{ $produk->judul }}</td>
                        <td class="px-4 py-3">{{ Str::limit($produk->deskripsi, 80) }}</td>
                        <td class="px-4 py-3 text-center flex justify-center space-x-2">
                            <a href="{{ route('admin.produk.edit', $produk->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded-lg font-medium transition-all duration-200 shadow-sm">
                                Edit
                            </a>
                            <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg font-medium transition-all duration-200 shadow-sm">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center px-4 py-6 text-gray-500">Tidak ada produk ditemukan</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
