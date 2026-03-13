@extends('layouts.app')

@section('title', 'My Profile - PageTurner')

@section('content')
<div class="max-w-4xl mx-auto py-12 px-4 sm:px-6 lg:px-8">

    {{-- Success Message --}}
    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-4 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <h1 class="text-3xl font-bold mb-8">My Profile</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')

            {{-- Profile Photo --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Profile Photo</label>
                <div class="flex items-center space-x-4">
                    <div class="w-24 h-24 rounded-full overflow-hidden bg-gray-200 flex items-center justify-center">
                        @php
                            $profilePhoto = $user->profile_photo_path ?? 'images/default-profile.png';
                        @endphp
                        <img src="{{ $user->profile_photo_path ? asset('storage/' . $user->profile_photo_path) : asset($profilePhoto) }}"
                             alt="Profile Photo"
                             class="w-24 h-24 object-cover rounded-full">
                    </div>
                    <input type="file" name="profile_photo" class="border rounded-md p-2 w-full">
                    @error('profile_photo')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Name --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}"
                       class="border-gray-300 rounded-md shadow-sm w-full p-2"
                       required>
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Email --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="border-gray-300 rounded-md shadow-sm w-full p-2"
                       required>
                @error('email')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">New Password (optional)</label>
                <input type="password" name="password" placeholder="Leave blank to keep current password"
                       class="border-gray-300 rounded-md shadow-sm w-full p-2">
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Password Confirmation --}}
            <div class="mb-6">
                <label class="block text-gray-700 font-medium mb-2">Confirm New Password</label>
                <input type="password" name="password_confirmation" placeholder="Confirm new password"
                       class="border-gray-300 rounded-md shadow-sm w-full p-2">
            </div>

            <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded hover:bg-indigo-700 transition">
                Update Profile
            </button>
        </form>
    </div>

    {{-- Two-Factor Authentication (not available for admins) --}}
    @unless($user->isAdmin())
    <div class="bg-white shadow rounded-lg p-6 mt-8">
        <h2 class="text-xl font-semibold mb-4">Security Settings</h2>

        <div class="mb-6">
            <h3 class="text-lg font-medium mb-3">Two-Factor Authentication</h3>
            <p class="text-gray-600 mb-4">
                Two-factor authentication adds an extra layer of security to your account.
            </p>
            
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <p class="font-medium">Status:</p>
                    @if($user->two_factor_enabled)
                        <span class="inline-block px-3 py-1 rounded text-white" style="background-color: #198754;">Enabled</span>
                    @else
                        <span class="inline-block px-3 py-1 rounded text-white" style="background-color: #6c757d;">Disabled</span>
                    @endif
                </div>
                
                <form action="{{ route('profile.toggle-2fa') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" 
                            class="px-4 py-2 rounded text-white transition
                                @if($user->two_factor_enabled)
                                    bg-red-600 hover:bg-red-700
                                @else
                                    bg-green-600 hover:bg-green-700
                                @endif">
                        {{ $user->two_factor_enabled ? 'Disable' : 'Enable' }} 2FA
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endunless

    {{-- Delete Account --}}
    <div class="bg-white shadow rounded-lg p-6 mt-8">
        <h2 class="text-xl font-semibold mb-4 text-red-600">Delete Account</h2>
        <p class="text-gray-600 mb-4">Once you delete your account, all of your data will be permanently removed. This action cannot be undone.</p>
        <form action="{{ route('profile.destroy') }}" method="POST" onsubmit="return confirm('Are you sure you want to delete your account? This action cannot be undone.')">
            @csrf
            @method('DELETE')

            <div class="mb-4">
                <label class="block text-gray-700 font-medium mb-2">Confirm Password</label>
                <input type="password" name="password" class="border-gray-300 rounded-md shadow-sm w-full p-2" required>
                @error('password')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700 transition">
                Delete Account
            </button>
        </form>
    </div>
</div>
@endsection