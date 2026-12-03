@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<div class="max-w-sm mx-auto mt-10 bg-white rounded-lg shadow p-6">
    <h1 class="text-xl font-bold mb-1">Geprek Irfan Sambalado</h1>
    <p class="text-sm text-gray-500 mb-4">Sistem pencatatan pesanan, stok, dan kas outlet.</p>
    <form method="POST" action="{{ route('login') }}" class="space-y-3">
        @csrf
        <div>
            <label class="block text-sm mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm mb-1">Kata sandi</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember"> Ingat saya</label>
        <button class="w-full bg-red-700 hover:bg-red-800 text-white rounded py-2">Masuk</button>
    </form>
</div>
@endsection
