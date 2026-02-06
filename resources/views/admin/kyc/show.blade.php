@extends('layouts.admin')

@section('header', 'Review KYC Application')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.kyc.index') }}" class="text-sm font-bold text-primary hover:text-primary/80 transition">&larr; Back to
            Approvals</a>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- User Info -->
        <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-bold leading-6 text-gray-900 mb-4">Applicant Information</h3>
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Full Name</label>
                        <div class="mt-1 text-gray-900">{{ $profile->user->first_name }} {{ $profile->user->last_name }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Email</label>
                        <div class="mt-1 text-gray-900">{{ $profile->user->email }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Phone</label>
                        <div class="mt-1 text-gray-900">{{ $profile->user->phone }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Address.</label>
                        <div class="mt-1 text-gray-900">{{ $profile->address_line1 }} {{ $profile->address_line2 }}</div>
                        <div class="text-gray-900">{{ $profile->city }}, {{ $profile->state }} {{ $profile->postal_code }}
                        </div>
                        <div class="text-gray-900">{{ $profile->country }}</div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">DOB</label>
                        <div class="mt-1 text-gray-900 font-medium">
                            {{ $profile->date_of_birth ? $profile->date_of_birth->format('M d, Y') : 'N/A' }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="bg-white shadow-sm sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-bold leading-6 text-gray-900 mb-4">Decision</h3>
                <div class="flex flex-col gap-4">
                    <form action="{{ route('admin.kyc.approve', $profile->kyc_id) }}" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full justify-center inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-green-500">
                            Approve Application
                        </button>
                        <p class="mt-2 text-xs text-gray-500">This will verify the user and enable full trading access.</p>
                    </form>

                    <div class="border-t border-gray-100 my-2"></div>

                    <form action="{{ route('admin.kyc.reject', $profile->kyc_id) }}" method="POST">
                        @csrf
                        <div>
                            <label for="reason" class="block text-sm font-medium text-gray-500">Rejection Reason</label>
                            <div class="mt-1">
                                <input type="text" name="reason" id="reason"
                                    class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-500 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                                    placeholder="e.g. Document blurry">
                            </div>
                        </div>
                        <button type="submit"
                            class="mt-4 w-full justify-center inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-red-500">
                            Reject Application
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Documents -->
        <div class="lg:col-span-2 bg-white shadow-sm sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-bold leading-6 text-gray-900 mb-4">Submitted Documents</h3>
                @if($profile->user->documents->isEmpty())
                    <p class="text-sm text-gray-500 italic">No documents uploaded.</p>
                @else
                    <ul role="list" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($profile->user->documents as $doc)
                            <li class="col-span-1 divide-y divide-gray-100 rounded-lg bg-white shadow-sm border border-gray-200">
                                <div class="flex w-full items-center justify-between space-x-6 p-6">
                                    <div class="flex-1 truncate">
                                        <div class="flex items-center space-x-3">
                                            <h3 class="truncate text-sm font-bold text-gray-900">{{ ucfirst($doc->doc_type) }}</h3>
                                        </div>
                                        <p class="mt-1 truncate text-sm text-gray-500">ID: {{ $doc->document_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="p-4 bg-gray-50">
                                    <div
                                        class="aspect-w-16 aspect-h-9 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                                        <!-- Placeholder for actual image/file viewing -->
                                        <svg class="h-12 w-12 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <div class="mt-2 text-center">
                                        <a href="#" class="text-xs font-bold text-primary hover:text-primary/80 transition">View Full Size</a>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection