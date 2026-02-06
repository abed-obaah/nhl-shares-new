@extends('layouts.app')

@section('title', 'Enable 2FA - NHL IceShares')

@section('content')
    <div class="max-w-md mx-auto py-10">
        <div class="card bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">
            <div class="mb-4 text-center">
                <h2 class="text-xl font-bold text-gray-900">Enable Two-Factor Authentication</h2>
                <p class="text-sm text-gray-600 mt-2">
                    Scan the QR code below with your authenticator app and enter the code to confirm.
                </p>
            </div>

            <div class="flex justify-center mb-6 bg-white p-4 rounded-lg">
                {!! $qrCodeUrl !!}
            </div>

            <div class="mb-4 text-center">
                <p class="text-xs text-gray-500 font-mono select-all">Secret: {{ $secret }}</p>
            </div>

            @if ($errors->any())
                <div class="mb-4">
                    <div class="font-bold text-red-700 text-sm">Whoops! Something went wrong.</div>
                    <ul class="mt-2 list-disc list-inside text-sm text-red-600">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('2fa.confirm') }}">
                @csrf

                <div class="mb-6">
                    <label for="code" class="block text-sm font-bold text-gray-700 mb-2 text-center">Authentication
                        Code</label>
                    <input id="code" type="text" name="code" required autofocus autocomplete="one-time-code"
                        class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6 text-center text-lg tracking-widest"
                        placeholder="000000">
                </div>

                <div class="flex flex-col gap-4">
                    <button type="submit" class="btn btn-primary w-full">
                        Confirm & Enable
                    </button>
                    <a href="{{ route('settings') }}"
                        class="text-sm text-gray-500 hover:text-gray-900 text-center font-medium">Cancel</a>
                </div>
            </form>
        </div>
    </div>
@endsection