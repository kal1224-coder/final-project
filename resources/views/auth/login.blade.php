@extends('layouts.app')
@section('title', 'Login - YG Training')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-[#f0faf4] py-12 px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-md border border-green-100 p-8 space-y-6">

        <div class="text-center">
            <div class="flex justify-center mb-3">
                <img src="/logo.svg" alt="YG Training" class="h-14 w-auto">
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900">Login</h2>
            <p class="text-gray-400 text-sm mt-1">Welcome back! Please enter your credentials.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#1a5c38] focus:border-transparent focus:outline-none transition bg-gray-50">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#1a5c38] focus:border-transparent focus:outline-none transition bg-gray-50">
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-500 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#1a5c38]">
                    Remember me
                </label>
            </div>
            <button type="submit"
                class="w-full bg-[#1a5c38] hover:bg-[#134429] text-white py-3 rounded-xl font-semibold text-sm transition shadow-md">
                Login
            </button>
        </form>

        <p class="text-center text-sm text-gray-500">
            Don't have an account?
            <a href="{{ route('register') }}" class="text-[#1a5c38] font-semibold hover:underline">Register</a>
        </p>
    </div>
</div>
@endsection
