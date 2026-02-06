@extends('layouts.guest')

@section('title', 'Contact Support - NHL IceShares')

@section('content')
    <div class="max-w-2xl mx-auto py-12 px-6 lg:px-8">
        <div class="text-center mb-12">
            <h1 class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl mb-4">Contact Support</h1>
            <p class="text-lg text-gray-600">Have a question or need assistance? Our team is here to help you 24/7.</p>
        </div>

        <div class="bg-white border border-gray-200 rounded-3xl p-8 shadow-sm">
            @if(session('success'))
                <div
                    class="bg-green-50 border border-green-200 text-green-700 p-4 rounded-xl mb-8 text-sm font-bold flex items-center gap-3">
                    <svg class="h-5 w-5 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ route('contact.store') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Full Name</label>
                        <input type="text" id="name" name="name" required placeholder="John Doe"
                            class="block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-gray-900 shadow-sm focus:ring-2 focus:ring-primary focus:border-primary transition duration-200">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-2">Email Address</label>
                        <input type="email" id="email" name="email" required placeholder="john@example.com"
                            class="block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-gray-900 shadow-sm focus:ring-2 focus:ring-primary focus:border-primary transition duration-200">
                    </div>
                </div>

                <div>
                    <label for="subject" class="block text-sm font-bold text-gray-700 mb-2">Subject</label>
                    <input type="text" id="subject" name="subject" required placeholder="How can we help?"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-gray-900 shadow-sm focus:ring-2 focus:ring-primary focus:border-primary transition duration-200">
                </div>

                <div>
                    <label for="message" class="block text-sm font-bold text-gray-700 mb-2">Message</label>
                    <textarea id="message" name="message" rows="5" required placeholder="Describe your issue in detail..."
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 py-3 px-4 text-gray-900 shadow-sm focus:ring-2 focus:ring-primary focus:border-primary transition duration-200"></textarea>
                </div>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-primary hover:bg-primary-hover text-gray-900 font-bold py-4 px-6 rounded-xl shadow-lg transition duration-300 transform hover:-translate-y-1">
                        Submit Support Ticket
                    </button>
                </div>
            </form>

            <div class="mt-10 pt-8 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Average Response Time: <span class="font-bold text-gray-700">24 Hours</span>
                </div>
                <a href="{{ route('login') }}"
                    class="text-sm font-bold text-primary hover:text-primary-hover transition-colors">
                    Back to Sign In
                </a>
            </div>
        </div>

        <div class="mt-12 grid grid-cols-1 md:grid-cols-3 gap-6 text-center">
            <div class="p-4">
                <p class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-1">Email</p>
                <p class="text-gray-600">support@nhliceshares.com</p>
            </div>
            <div class="p-4">
                <p class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-1">Location</p>
                <p class="text-gray-600">New York, NY</p>
            </div>
            <div class="p-4">
                <p class="text-sm font-bold text-gray-900 uppercase tracking-widest mb-1">Hours</p>
                <p class="text-gray-600">Mon-Sun (Open 24/7)</p>
            </div>
        </div>
    </div>
@endsection