@extends('layouts.admin')

@section('header', 'Wallet Approvals')

@section('content')
    <div class="bg-white rounded-lg border border-gray-800 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-800">
            <thead class="bg-white border border-gray-200 shadow-sm/50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">User</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Type</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Amount</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800 bg-white">
                @forelse($deposits as $tx)
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                            <div class="flex items-center">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $tx->user->first_name }} {{ $tx->user->last_name }}
                                    </div>
                                    <div class="text-gray-600">{{ $tx->user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                            {{ $tx->created_at->format('M d, H:i') }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            {{ ucfirst($tx->tx_type) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-gray-900">
                            {{ number_format($tx->amount, 2) }} {{ $tx->currency }}
                        </td>
                        <td
                            class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 flex justify-end gap-2">
                            <form action="{{ route('admin.wallet.approve', $tx->tx_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-green-700 font-bold hover:text-green-300">Approve</button>
                            </form>
                            <span class="text-gray-600">|</span>
                            <form action="{{ route('admin.wallet.reject', $tx->tx_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-red-400 hover:text-red-300">Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-gray-600 text-sm">
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No pending deposits</h3>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection