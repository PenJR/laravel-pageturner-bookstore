@extends('layouts.app')

@section('title', 'Verify Two-Factor Code - PageTurner')

@section('content')
<div class="max-w-md mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <div class="bg-white shadow rounded-lg p-8">
        <h1 class="text-2xl font-bold mb-6 text-center">Two-Factor Verification</h1>

        <p class="text-gray-600 text-center mb-8">
            We've sent a 6-digit code to your email. Enter it below to verify your identity.
        </p>

        {{-- Display validation errors --}}
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded">
                @foreach ($errors->all() as $error)
                    <p class="text-red-600 text-sm">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('2fa.verify.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label for="code" class="block text-gray-700 font-medium mb-2">
                    Verification Code
                </label>
                <input 
                    type="text" 
                    id="code" 
                    name="code" 
                    maxlength="6"
                    inputmode="numeric"
                    pattern="[0-9]{6}"
                    placeholder="000000"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg text-center text-2xl tracking-widest focus:outline-none focus:ring-2 focus:ring-green-500 @error('code') border-red-500 @enderror"
                    required
                    autofocus>
                @error('code')
                    <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                @enderror
            </div>

            <button 
                type="submit" 
                class="w-full bg-green-600 text-white font-medium py-2 rounded-lg hover:bg-green-700 transition">
                Verify Code
            </button>
        </form>

        <div class="mt-6 text-center text-sm text-gray-600">
            <p>Didn't receive the code? <a href="{{ route('login') }}" class="text-green-600 hover:underline">Try logging in again</a></p>
        </div>
    </div>
</div>
@endsection
