@extends('layouts.guest')

@section('title', 'Verify Email - NHL IceShares')

@section('content')
    <div class="card bg-white border border-gray-200 rounded-2xl p-8 shadow-sm max-w-md mx-auto text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">Verify Your Email</h1>
        <p class="text-gray-600 mb-8">
            Thanks for signing up! Before getting started, you must verify your email address.
        </p>

        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <button type="submit" class="btn btn-primary w-full">Resend Verification Email</button>
        </form>

        <div class="mt-8 pt-6 border-t border-gray-100">
            <p class="text-gray-500 text-sm italic">
                (For demo purposes) <br>
                <a href="{{ route('verification.verify.mock') }}" class="text-primary font-bold hover:underline">Click here
                    to simulate
                    verifying email</a>
            </p>
        </div>
    </div>
@endsection