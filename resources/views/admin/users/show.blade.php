@extends('layouts.admin')

@section('header', 'User Details')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div class="min-w-0 flex-1">
            <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                {{ $user->first_name }} {{ $user->last_name }}
            </h2>
            <p class="mt-1 text-sm text-gray-600">{{ $user->email }}</p>
        </div>
        <div class="flex gap-3">
            @if($user->kycProfile && ($user->kyc_status === 'pending' || $user->kyc_status === 'in_review'))
                <form action="{{ route('admin.kyc.approve', $user->kycProfile->kyc_id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center rounded-md bg-green-600 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-green-500">Approve
                        KYC</button>
                </form>
                <form action="{{ route('admin.kyc.reject', $user->kycProfile->kyc_id) }}" method="POST">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-red-500">Reject
                        KYC</button>
                </form>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
        <!-- Profile Card -->
        <div class="bg-white shadow sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900 mb-4">Profile Information</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">User ID</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->user_id }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Phone</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->phone }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Team Preference</dt>
                        <dd class="mt-1 text-sm text-gray-900">{{ $user->team_preference ?? 'None' }}</dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Account Status</dt>
                        <dd class="mt-1 text-sm text-gray-900">
                            <span
                                class="inline-flex items-center rounded-md px-2 py-1 text-xs font-bold ring-1 ring-inset {{ $user->is_active ? 'bg-green-50 text-green-700 ring-green-600/20' : 'bg-red-50 text-red-700 ring-red-600/20' }}">
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Wallet Card -->
        <div class="bg-white shadow sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900 mb-4">Wallet Summary</h3>
                <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Available Balance</dt>
                        <dd class="mt-1 text-2xl font-bold text-gray-900">
                            {{ number_format($user->wallet->available ?? 0, 2) }}
                            XRP
                        </dd>
                    </div>
                    <div class="sm:col-span-1">
                        <dt class="text-sm font-medium text-gray-500">Invested</dt>
                        <dd class="mt-1 text-2xl font-bold text-gray-900">
                            {{ number_format($user->wallet->invested ?? 0, 2) }}
                            XRP
                        </dd>
                    </div>
                    <div class="sm:col-span-2 border-t border-gray-100 pt-4 mt-2">
                        <dt class="text-sm font-medium text-gray-500">Wallet ID</dt>
                        <dd class="mt-1 text-xs font-mono text-gray-500">{{ $user->wallet->wallet_id ?? 'No Wallet' }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Documents / KYC -->
        <div class="lg:col-span-2 bg-white shadow sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900 mb-4">Documents (KYC)</h3>
                @if($user->documents->isEmpty())
                    <p class="text-sm text-gray-500 italic">No documents uploaded.</p>
                @else
                    <ul role="list" class="divide-y divide-gray-100 rounded-md border border-gray-200">
                        @foreach($user->documents as $doc)
                            <li class="flex items-center justify-between py-3 pl-3 pr-4 text-sm">
                                <div class="flex w-0 flex-1 items-center">
                                    <svg class="h-5 w-5 flex-shrink-0 text-gray-500" viewBox="0 0 20 20" fill="currentColor"
                                        aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M15.621 4.379a3 3 0 00-4.242 0l-7 7a3 3 0 004.241 4.243h.001l.497-.5a.75.75 0 011.064 1.057l-.498.501-.002.002a4.5 4.5 0 01-6.364-6.364l7-7a4.5 4.5 0 016.368 6.36l-3.455 3.553A2.625 2.625 0 119.52 9.52l3.45-3.451a.75.75 0 111.061 1.06l-3.45 3.451a1.125 1.125 0 001.587 1.595l3.454-3.553a3 3 0 000-4.242z"
                                            clip-rule="evenodd" />
                                    </svg>
                                    <span class="ml-2 w-0 flex-1 truncate text-gray-600">{{ $doc->doc_type }}
                                        ({{ $doc->status }})</span>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <a href="{{ route('admin.documents.download', $doc->document_id) }}"
                                        class="font-bold text-primary hover:text-primary/80 transition">Download</a>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>

    <!-- Send Email Modal (Simplified as inline form for now, or toggleable) -->
    <div x-data="{ open: false }" class="mt-8">
        <div class="flex justify-end mb-4">
            <button @click="open = !open" type="button"
                class="inline-flex items-center rounded-md bg-primary px-4 py-2 text-sm font-bold text-gray-900 shadow-sm hover:bg-primary/80 transition">
                <span x-show="!open">Compose Email</span>
                <span x-show="open">Close Email Form</span>
            </button>
        </div>

        <div x-show="open" class="bg-white shadow-sm sm:rounded-lg border border-gray-200 mb-8" style="display: none;">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-bold leading-6 text-gray-900 mb-4">Send Email to {{ $user->first_name }}</h3>
                <form action="{{ route('admin.users.email', $user->user_id) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-y-6">
                        <div>
                            <label for="subject" class="block text-sm font-medium leading-6 text-gray-500">Subject</label>
                            <div class="mt-2">
                                <input type="text" name="subject" id="subject"
                                    class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                                    placeholder="Subject line">
                            </div>
                        </div>
                        <div>
                            <label for="message" class="block text-sm font-medium leading-6 text-gray-500">Message</label>
                            <div class="mt-2">
                                <textarea id="message" name="message" rows="4"
                                    class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                                    placeholder="Write your message here..."></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="mt-6 flex items-center justify-end gap-x-6">
                        <button type="submit"
                            class="rounded-md bg-primary px-4 py-2 text-sm font-bold text-gray-900 shadow-sm hover:bg-primary/80 transition">Send
                            Email</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Recent Transactions -->
    <div class="lg:col-span-2 bg-white shadow sm:rounded-lg border border-gray-200">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-base font-semibold leading-6 text-gray-900 mb-4">Recent Transactions</h3>
            @if($user->transactions->isEmpty())
                <p class="text-sm text-gray-500 italic">No transactions found.</p>
            @else
                <div class="overflow-hidden shadow-sm border border-gray-200 sm:rounded-lg">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-bold text-gray-900">Date</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Type</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Amount</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @foreach($user->transactions->take(5) as $tx)
                                <tr>
                                    <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900">
                                        {{ $tx->created_at->format('M d, H:i') }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ ucfirst($tx->tx_type) }}</td>
                                    <td
                                        class="whitespace-nowrap px-3 py-4 text-sm font-bold text-gray-900 {{ $tx->sign == '+' ? 'text-green-600' : '' }}">
                                        {{ $tx->amount }} {{ $tx->currency }}
                                    </td>
                                    <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">{{ ucfirst($tx->status) }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Account Actions & Role Management -->
    <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
        <div class="bg-white shadow sm:rounded-lg border border-gray-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-gray-900 mb-4">Role Management</h3>
                <form action="{{ route('admin.users.update-role', $user->user_id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="flex items-end gap-4">
                        <div class="flex-1">
                            <label for="role" class="block text-sm font-medium text-gray-500 mb-1">Assign Role</label>
                            <select name="role" id="role"
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                                <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>Investor (Standard
                                    User)</option>
                                <option value="ops" {{ $user->role === 'ops' ? 'selected' : '' }}>Operations</option>
                                <option value="compliance" {{ $user->role === 'compliance' ? 'selected' : '' }}>Compliance
                                </option>
                                <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrator
                                </option>
                            </select>
                        </div>
                        <button type="submit"
                            class="rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50 transition">Update
                            Role</button>
                    </div>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-100">
                    <h4 class="text-sm font-medium text-gray-500 mb-2">Toggle Status</h4>
                    <form action="{{ route('admin.users.toggle-status', $user->user_id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                            class="inline-flex items-center rounded-md px-3 py-2 text-sm font-semibold shadow-sm transition {{ $user->is_active ? 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/20 hover:bg-red-100' : 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20 hover:bg-green-100' }}">
                            {{ $user->is_active ? 'Deactivate Account' : 'Reactivate Account' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="bg-red-50 shadow sm:rounded-lg border border-red-200">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-base font-semibold leading-6 text-red-900 mb-4">Danger Zone</h3>
                <p class="text-sm text-red-600 mb-4">Once deleted, the user's account and all associated data cannot be
                    recovered. Please be absolutely certain.</p>
                <form action="{{ route('admin.users.destroy', $user->user_id) }}" method="POST"
                    onsubmit="return confirm('ARE YOU SURE? This action is permanent and cannot be undone.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="inline-flex items-center rounded-md bg-red-600 px-4 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-700 transition">
                        Delete User Account
                    </button>
                </form>
            </div>
        </div>
    </div>
    </div>
@endsection