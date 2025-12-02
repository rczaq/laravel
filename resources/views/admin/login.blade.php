@extends('layouts.app')

@section('title', 'Login Admin - Geprek Josss Gandos')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-orange-600 via-orange-500 to-yellow-400 relative overflow-hidden">
    {{-- 🔥 Background dekorasi --}}
    <div class="absolute inset-0 bg-[url('/images/pattern.svg')] opacity-10 mix-blend-overlay"></div>
    
    {{-- 🔥 Kartu login --}}
    <div class="relative bg-white/90 backdrop-blur-md rounded-2xl shadow-2xl p-8 w-full max-w-md border border-orange-200">
        <div class="text-center mb-6">
            <div class="text-5xl mb-2">🐔</div>
            <h2 class="text-3xl font-extrabold text-orange-700 drop-shadow">Login Admin</h2>
            <p class="text-gray-600 text-sm">Area khusus kru Geprek Josss Gandos 🔥</p>
        </div>

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 border border-red-300">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block font-semibold text-gray-700 mb-1">📧 Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" 
                       placeholder="admin@geprekjosss.com" required>
            </div>

            <div>
                <label for="password" class="block font-semibold text-gray-700 mb-1">🔒 Password</label>
                <input type="password" name="password" id="password" 
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-orange-400 focus:outline-none" 
                       placeholder="••••••••" required>
            </div>

            <div class="flex items-center justify-between text-sm text-gray-700">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="remember" class="form-checkbox text-orange-600">
                    <span class="ml-2">Ingat saya</span>
                </label>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit" 
                        class="flex-1 bg-gradient-to-r from-orange-600 to-red-600 text-white font-semibold py-2 rounded-lg shadow-md hover:opacity-90 transition">
                    🔑 Login
                </button>
                <a href="{{ route('produk.index') }}" 
                   class="flex-1 text-center bg-gray-700 text-white font-semibold py-2 rounded-lg hover:bg-gray-800 transition">
                    🍗 Bukan Admin
                </a>
            </div>
        </form>
    </div>

    {{-- 🔥 Efek cahaya di background --}}
    <div class="absolute -top-40 -left-40 w-96 h-96 bg-orange-400 rounded-full mix-blend-multiply blur-3xl opacity-30 animate-pulse"></div>
    <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-red-500 rounded-full mix-blend-multiply blur-3xl opacity-30 animate-pulse"></div>
</div>
@endsection
