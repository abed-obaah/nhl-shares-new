@extends('layouts.admin')

@section('header', 'Ticket Details')

@section('content')
    <div class="max-w-3xl">
        <div class="mb-6">
            <a href="{{ route('admin.support.index') }}" class="text-sm text-primary font-bold hover:text-blue-300">&larr; Back to
                List</a>
        </div>

        <div class="bg-white border border-gray-200 shadow-sm border rounded-2xl overflow-hidden mb-6">
            <div class="px-6 py-6 border-b border-gray-100">
                <div class="flex justify-between items-start">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900 mb-1">{{ $ticket->subject }}</h2>
                        <p class="text-sm text-gray-600">By {{ $ticket->user->first_name }} {{ $ticket->user->last_name }}
                            ({{ $ticket->user->email }}) on {{ $ticket->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    <span
                        class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $ticket->status == 'open' ? 'bg-yellow-50 text-yellow-700 font-bold ring-yellow-600/20' : 'bg-green-50 text-green-700 font-bold ring-green-600/20' }}">
                        {{ ucfirst($ticket->status) }}
                    </span>
                </div>
            </div>
            <div class="px-6 py-6">
                <h3 class="text-sm font-medium text-gray-300 uppercase tracking-wider mb-3">Message</h3>
                <div class="prose prose-invert max-w-none text-gray-300 bg-gray-50 p-4 rounded-lg">
                    {{ $ticket->message }}
                </div>
            </div>
        </div>

        @if($ticket->admin_reply)
            <div class="bg-white border border-gray-200 shadow-sm border rounded-2xl overflow-hidden p-6 mb-6">
                <h3 class="text-sm font-medium text-primary font-bold uppercase tracking-wider mb-3">Admin Reply</h3>
                <div class="prose prose-invert max-w-none text-gray-300">
                    {{ $ticket->admin_reply }}
                </div>
                <p class="text-xs text-gray-500 mt-4">Replied at: {{ $ticket->replied_at }}</p>
            </div>
        @else
            <div class="bg-white border border-gray-200 shadow-sm border rounded-2xl overflow-hidden p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Post a Reply</h3>
                <form method="POST" action="{{ route('admin.support.reply', $ticket->ticket_id) }}">
                    @csrf
                    <div class="mb-4">
                        <textarea name="reply" rows="4"
                            class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset  focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6"
                            required placeholder="Type your response..."></textarea>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                            class="rounded-md bg-primary px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Send
                            Reply</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endsection