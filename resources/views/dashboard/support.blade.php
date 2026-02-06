@extends('layouts.app')

@section('title', 'My Tickets - NHL IceShares')

@section('content')
    <div class="max-w-4xl mx-auto py-10">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Support Tickets</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- New Ticket Form -->
            <div>
                <div class="card bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">Create New Ticket</h2>
                    <p class="text-gray-600 text-sm mb-6">Describe your issue and we'll assist you ASAP.</p>

                    @if(session('success'))
                        <div class="bg-green-50 border border-green-200 text-green-700 p-3 rounded-md mb-4 text-sm font-bold">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('dashboard.support.store') }}">
                        @csrf
                        <div class="mb-4">
                            <label for="subject" class="block text-sm font-bold text-gray-700 mb-2">Subject</label>
                            <input type="text" id="subject" name="subject" required
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                        </div>

                        <div class="mb-6">
                            <label for="message" class="block text-sm font-bold text-gray-700 mb-2">Message</label>
                            <textarea id="message" name="message" rows="4" required
                                class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-full">Submit Ticket</button>
                    </form>
                </div>
            </div>

            <!-- History -->
            <div>
                <div class="card bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">My Tickets</h2>
                    @php
                        $myTickets = \App\Models\SupportTicket::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
                    @endphp

                    @if($myTickets->count() > 0)
                        <div class="space-y-4 max-h-[600px] overflow-y-auto pr-2 font-bold">
                            @foreach($myTickets as $ticket)
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-100">
                                    <div class="flex justify-between items-start mb-2">
                                        <h3 class="font-bold text-gray-900">{{ $ticket->subject }}</h3>
                                        @if($ticket->status == 'open')
                                            <span class="px-2 py-0.5 rounded text-xs font-bold bg-yellow-50 text-yellow-700 border border-yellow-200">Open</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded text-xs font-bold bg-green-50 text-green-700 border border-green-200">Closed</span>
                                        @endif
                                    </div>
                                    <p class="text-sm text-gray-600 mb-3 font-medium">{{ $ticket->message }}</p>
                                    
                                    @if($ticket->admin_reply)
                                        <div class="mt-3 pl-3 border-l-2 border-primary">
                                            <p class="text-xs text-primary font-bold mb-1 italic">Support Team:</p>
                                            <p class="text-sm text-gray-800 font-medium">{{ $ticket->admin_reply }}</p>
                                        </div>
                                    @else
                                        <p class="text-xs text-gray-400 mt-2 italic font-medium">Awaiting reply...</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8">
                            <p class="text-gray-500 text-sm">No tickets found.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
