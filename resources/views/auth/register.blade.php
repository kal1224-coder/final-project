@extends('layouts.app')
@section('title', 'Register - YG Training')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center bg-[#f0faf4] py-12 px-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-md border border-green-100 p-8 space-y-6">

        <div class="text-center">
            <div class="flex justify-center mb-3">
                <img src="/logo.svg" alt="YG Training" class="h-14 w-auto">
            </div>
            <h2 class="text-2xl font-extrabold text-gray-900">Create Account</h2>
            <p class="text-gray-400 text-sm mt-1">Join YG Training and start learning today.</p>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#1a5c38] focus:border-transparent focus:outline-none transition bg-gray-50"
                    placeholder="Your full name">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#1a5c38] focus:border-transparent focus:outline-none transition bg-gray-50"
                    placeholder="your@email.com">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" name="password" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#1a5c38] focus:border-transparent focus:outline-none transition bg-gray-50"
                    placeholder="Min. 4 characters">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                    class="w-full px-4 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-[#1a5c38] focus:border-transparent focus:outline-none transition bg-gray-50">
            </div>
            <button type="submit"
                class="w-full bg-[#1a5c38] hover:bg-[#134429] text-white py-3 rounded-xl font-semibold text-sm transition shadow-md">
                Create Account
            </button>
        </form>

        <p class="text-center text-sm text-gray-500">
            Already have an account?
            <a href="{{ route('login') }}" class="text-[#1a5c38] font-semibold hover:underline">Login</a>
        </p>
    </div>
</div>
@endsection
