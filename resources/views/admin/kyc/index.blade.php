@extends('layouts.admin')

@section('header', 'KYC Approvals')

@section('content')
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-bold text-gray-900 sm:pl-6">User</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Submitted</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Status</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($pending as $profile)
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                            <div class="flex items-center">
                                <div
                                    class="h-10 w-10 flex-shrink-0 rounded-full bg-gray-100 flex items-center justify-center text-primary font-bold">
                                    {{ substr($profile->user->first_name, 0, 1) }}{{ substr($profile->user->last_name, 0, 1) }}
                                </div>
                                <div class="ml-4">
                                    <div class="font-bold text-gray-900">{{ $profile->user->first_name }}
                                        {{ $profile->user->last_name }}
                                    </div>
                                    <div class="text-gray-500">{{ $profile->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                            {{ $profile->created_at->diffForHumans() }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <span
                                class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-semibold text-yellow-700 ring-1 ring-inset ring-yellow-600/20">
                                Pending Review
                            </span>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <a href="{{ route('admin.kyc.show', $profile->kyc_id) }}"
                                class="text-primary font-bold hover:text-primary/80">Review</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500 text-sm">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <h3 class="mt-2 text-sm font-bold text-gray-900">All caught up!</h3>
                            <p class="mt-1 text-gray-600">No pending KYC applications.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection