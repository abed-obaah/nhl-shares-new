@extends('layouts.guest')

@section('title', 'Two-Factor Authentication - NHL IceShares')

@section('content')
    <div class="card bg-white border border-gray-200 rounded-2xl p-8 shadow-sm max-w-md mx-auto">
        <div class="mb-4">
            <h2 class="text-xl font-bold text-gray-900">Two-Factor Authentication</h2>
            <p class="text-sm text-gray-600 mt-2">
                Please enter the code from your authenticator app to continue.
            </p>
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

        <form method="POST" action="{{ route('2fa.store') }}">
            @csrf

            <div class="mb-4">
                <label for="code" class="block text-sm font-bold text-gray-700 mb-2">Authentication Code</label>
                <input id="code" type="text" name="code" required autofocus autocomplete="one-time-code"
                    class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                    placeholder="123456">
            </div>

            <div class="flex items-center justify-between mt-6">
                <button type="submit" class="btn btn-primary w-full">
                    Verify & Continue
                </button>
            </div>
        </form>
    </div>
@endsection