@extends('layouts.app')

@section('title', 'Notifications - NHL IceShares')

@section('content')
    <div class="max-w-4xl mx-auto py-10">
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Notifications</h1>
            @if($broadcasts->count() > 0)
                <form action="{{ route('notifications.read-all') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-bold text-primary hover:text-primary-hover transition">
                        Mark all as read
                    </button>
                </form>
            @endif
        </div>

        @if($broadcasts->count() > 0)
            <div class="space-y-4">
                @foreach($broadcasts as $broadcast)
                    @php
                        $isRead = $user->broadcasts->contains($broadcast->id);
                    @endphp
                    <div
                        class="card bg-white border {{ $isRead ? 'border-gray-200' : 'border-primary/30 shadow-md ring-1 ring-primary/5' }} rounded-2xl p-6 transition-all">
                        <div class="flex items-start gap-4">
                            <div class="shrink-0 mt-1">
                                @if($broadcast->type === 'warning')
                                    <div class="p-2 bg-yellow-50 rounded-lg">
                                        <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                                        </svg>
                                    </div>
                                @elseif($broadcast->type === 'success')
                                    <div class="p-2 bg-green-50 rounded-lg">
                                        <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                @else
                                    <div class="p-2 bg-blue-50 rounded-lg">
                                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                                        </svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-1">
                                <div class="flex items-center justify-between mb-1">
                                    <h3 class="text-lg font-bold text-gray-900 {{ $isRead ? 'opacity-70' : '' }}">
                                        {{ $broadcast->title }}</h3>
                                    <span
                                        class="text-xs font-medium text-gray-400">{{ $broadcast->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-gray-600 leading-relaxed mb-4 {{ $isRead ? 'opacity-60' : '' }}">
                                    {{ $broadcast->content }}</p>

                                @if(!$isRead)
                                    <form action="{{ route('notifications.read', $broadcast) }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                            class="text-sm font-bold text-primary hover:text-primary-hover transition flex items-center gap-1">
                                            Mark as read
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                            </svg>
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs font-bold text-gray-400 flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                                        </svg>
                                        Read
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-8">
                    {{ $broadcasts->links() }}
                </div>
            </div>
        @else
            <div class="card bg-white border border-gray-200 rounded-2xl p-12 text-center">
                <div class="w-16 h-16 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                    </svg>
                </div>
                <h3 class="text-lg font-bold text-gray-900 mb-1">No notifications yet</h3>
                <p class="text-gray-500">When the admin sends a broadcast, it will appear here.</p>
            </div>
        @endif
    </div>
@endsection