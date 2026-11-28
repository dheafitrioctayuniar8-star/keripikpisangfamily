@extends('layouts.app')

@section('title', 'Pengaturan Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Pengaturan Akun</h1>
        <p class="mt-1 text-gray-500">Perbarui nama, email, atau kata sandi akun Anda.</p>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" class="max-w-2xl space-y-5 rounded-xl bg-white p-6 shadow-sm">
        @csrf
        @method('PUT')
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Nama</label>
            <input id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
            @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="email" class="mb-1 block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="255" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
            @error('email') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <hr>
        <p class="text-sm text-gray-500">Kosongkan bagian kata sandi jika tidak ingin menggantinya.</p>
        <div>
            <label for="current_password" class="mb-1 block text-sm font-medium text-gray-700">Kata sandi saat ini</label>
            <input id="current_password" name="current_password" type="password" autocomplete="current-password" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
            @error('current_password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password" class="mb-1 block text-sm font-medium text-gray-700">Kata sandi baru</label>
            <input id="password" name="password" type="password" autocomplete="new-password" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
            @error('password') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="password_confirmation" class="mb-1 block text-sm font-medium text-gray-700">Konfirmasi kata sandi baru</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" class="w-full rounded-lg border border-gray-300 px-4 py-2.5">
        </div>
        <button type="submit" class="rounded-lg bg-indigo-900 px-5 py-2.5 font-semibold text-white hover:bg-indigo-800">Simpan Pengaturan</button>
    </form>
@endsection
