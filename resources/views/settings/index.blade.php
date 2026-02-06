@extends('layouts.app')

@section('title', 'Settings - NHL IceShares')

@section('content')
    <div class="max-w-4xl mx-auto py-10" x-data="{ activeTab: 'profile' }">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Account Settings</h1>

        <div class="flex space-x-4 mb-8 border-b border-gray-200 pb-1 overflow-x-auto">
            <button @click="activeTab = 'profile'"
                :class="{ 'border-primary text-primary': activeTab === 'profile', 'border-transparent text-gray-500 hover:text-gray-900': activeTab !== 'profile' }"
                class="whitespace-nowrap border-b-2 py-2 px-4 text-sm font-bold transition-colors">
                Profile
            </button>
            <button @click="activeTab = 'security'"
                :class="{ 'border-primary text-primary': activeTab === 'security', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'security' }"
                class="whitespace-nowrap border-b-2 py-2 px-4 text-sm font-bold transition-colors">
                Security
            </button>
            <button @click="activeTab = 'verification'"
                :class="{ 'border-primary text-primary': activeTab === 'verification', 'border-transparent text-gray-500 hover:text-gray-700': activeTab !== 'verification' }"
                class="whitespace-nowrap border-b-2 py-2 px-4 text-sm font-bold transition-colors">
                Verification
            </button>
        </div>

        <!-- Profile Tab -->
        <div x-show="activeTab === 'profile'" class="space-y-6">
            <div class="card bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Personal Information</h2>
                @if(session('status') === 'profile-updated')
                    <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-md mb-4 text-sm font-bold">
                        Profile updated successfully.
                    </div>
                @endif
                @if(session('status') === 'avatar-updated')
                    <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-md mb-4 text-sm font-bold">
                        Profile picture updated successfully.
                    </div>
                @endif

                <div class="flex items-center space-x-6 mb-8 pb-8 border-b border-gray-100">
                    <div class="shrink-0 relative group">
                        @if($user->avatar_url)
                            <img class="h-24 w-24 object-cover rounded-full ring-4 ring-primary/10"
                                src="{{ asset('storage/' . $user->avatar_url) }}" alt="Profile picture">
                        @else
                            <div
                                class="h-24 w-24 rounded-full bg-gray-100 flex items-center justify-center ring-4 ring-primary/10">
                                <span
                                    class="text-2xl font-bold text-gray-400">{{ strtoupper(substr($user->first_name, 0, 1) . substr($user->last_name, 0, 1)) }}</span>
                            </div>
                        @endif
                    </div>
                    <div>
                        <form method="POST" action="{{ route('settings.update-avatar') }}" enctype="multipart/form-data"
                            class="flex flex-col space-y-2">
                            @csrf
                            <label class="block">
                                <span class="sr-only">Choose profile photo</span>
                                <input type="file" name="avatar" onchange="this.form.submit()" class="block w-full text-sm text-gray-500
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-full file:border-0
                                        file:text-sm file:font-semibold
                                        file:bg-primary/10 file:text-primary
                                        hover:file:bg-primary/20 transition cursor-pointer
                                    " />
                            </label>
                            <p class="text-xs text-gray-500 font-medium">JPG, GIF or PNG. Max 2MB.</p>
                        </form>
                    </div>
                </div>

                <form method="POST" action="{{ route('settings.update-profile') }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">First Name</label>
                            <input type="text" value="{{ $user->first_name }}" disabled
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-500 shadow-sm ring-1 ring-inset ring-gray-200 sm:text-sm sm:leading-6 cursor-not-allowed">
                        </div>
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">Last Name</label>
                            <input type="text" value="{{ $user->last_name }}" disabled
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-500 shadow-sm ring-1 ring-inset ring-gray-200 sm:text-sm sm:leading-6 cursor-not-allowed">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-bold text-gray-700 mb-2">Phone Number</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Security Tab -->
        <div x-show="activeTab === 'security'" class="space-y-6" style="display: none;">
            <div class="card bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Change Password</h2>
                @if(session('status') === 'password-updated')
                    <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-md mb-4 text-sm font-bold">
                        Password updated successfully.
                    </div>
                @endif
                <form method="POST" action="{{ route('settings.update-password') }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-4 mb-6">
                        <div>
                            <label for="current_password" class="block text-sm font-bold text-gray-700 mb-2">Current
                                Password</label>
                            <input type="password" name="current_password" id="current_password" required
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                            @error('current_password', 'updatePassword')
                                <p class="mt-1 text-sm text-red-600 font-bold">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password" class="block text-sm font-bold text-gray-700 mb-2">New Password</label>
                            <input type="password" name="password" id="password" required
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                            @error('password', 'updatePassword')
                                <p class="mt-1 text-sm text-red-600 font-bold">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">Confirm
                                Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" required
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn btn-primary">Update Password</button>
                    </div>
                </form>
            </div>

            <div class="card bg-white border border-gray-200 rounded-2xl p-6 shadow-sm mt-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Two-Factor Authentication</h2>
                        <p class="text-sm text-gray-600 mt-1">Add an extra layer of security to your account.</p>
                    </div>
                    <div class="flex items-center space-x-4">
                        @if($user->two_factor_enabled)
                            <span
                                class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Enabled</span>
                            <form method="POST" action="{{ route('2fa.destroy') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="btn bg-red-500/10 text-red-500 hover:bg-red-500/20 border-red-500/20">
                                    Disable
                                </button>
                            </form>
                        @else
                            <a href="{{ route('2fa.setup') }}" class="btn btn-primary">
                                Enable 2FA
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Verification Tab -->
        <div x-show="activeTab === 'verification'" class="space-y-6" style="display: none;">
            <div class="card bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Identity Verification</h2>

                @if($user->id_status === 'approved')
                    <div class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-md">
                        <div class="flex">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-600" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd"
                                        d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium">Your identity has been verified.</p>
                            </div>
                        </div>
                    </div>
                @elseif($user->id_status === 'pending')
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-700 p-4 rounded-md">
                        <p class="text-sm font-medium">Verification in progress. We are reviewing your documents.</p>
                    </div>
                @else
                    <p class="text-gray-600 mb-6">Please upload a valid Government ID (Passport, Driver's License) to verify
                        your identity.</p>

                    <form method="POST" action="{{ route('verification.upload') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-6">
                            <label for="document" class="block text-sm font-bold text-gray-700 mb-2">Upload ID
                                Document</label>
                            <input type="file" name="document" id="document" required class="block w-full text-sm text-gray-600
                                                                                file:mr-4 file:py-2 file:px-4
                                                                                file:rounded-md file:border-0
                                                                                file:text-sm file:font-bold
                                                                                 file:bg-primary file:text-gray-900
                                                                                hover:file:bg-primary-hover transition">
                        </div>
                        <button type="submit" class="btn btn-primary">Upload Document</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection