@extends('layouts.guest')

@section('title', 'Login')

@section('content')
    <x-card padding="false">
        <div class="p-6">
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                        class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                    @error('email')
                        <p class="text-sm text-error mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" id="password" required
                        class="w-full rounded-radius-sm border border-gray-300 px-3 py-2 text-sm focus:border-primary focus:ring-[3px] focus:ring-primary/30 outline-none transition-all">
                </div>
                <div class="flex items-center justify-between">
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="remember"
                            class="rounded-radius-sm border-gray-300 text-primary focus:ring-primary">
                        <span class="text-sm text-gray-600">Ingat saya</span>
                    </label>
                </div>
                <x-button type="submit" variant="primary" size="md" class="w-full">
                    Masuk
                </x-button>
            </form>
        </div>
    </x-card>
    <p class="text-center text-xs text-gray-400 mt-6">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
@endsection
