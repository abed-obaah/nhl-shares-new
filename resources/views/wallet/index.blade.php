@extends('layouts.app')

@section('title', 'Wallet History - NHL IceShares')

@section('content')
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            <div class="md:flex md:items-center md:justify-between mb-8">
                <div class="min-w-0 flex-1">
                    <nav class="flex mb-4" aria-label="Breadcrumb">
                        <ol role="list" class="flex items-center space-x-4">
                            <li>
                                <div class="flex items-center">
                                    <a href="{{ route('dashboard') }}"
                                        class="text-sm font-medium text-gray-500 hover:text-gray-900">Dashboard</a>
                                </div>
                            </li>
                            <li>
                                <div class="flex items-center">
                                    <svg class="h-5 w-5 flex-shrink-0 text-gray-600" fill="currentColor" viewBox="0 0 20 20"
                                        aria-hidden="true">
                                        <path d="M5.555 17.776l8-16 .894.448-8 16-.894-.448z" />
                                    </svg>
                                    <a href="#" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-900"
                                        aria-current="page">Wallet</a>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">My
                        Wallet
                    </h2>
                </div>
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <a href="{{ route('wallet.withdraw') }}"
                        class="inline-flex items-center rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">Withdraw</a>
                    <a href="{{ route('wallet.deposit') }}"
                        class="ml-3 inline-flex items-center rounded-md bg-primary px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary/80 focus-visible:outline focus-visible:outline-1 focus-visible:outline-offset-1 focus-visible:outline-primary">Deposit
                        Funds</a>
                </div>
            </div>

            <!-- Balance Card -->
            <div class="bg-white overflow-hidden shadow-sm rounded-lg mb-8 border border-gray-200">
                <div class="px-4 py-5 sm:p-6">
                    <p class="text-sm text-gray-500 uppercase tracking-wide">Available Balance (USD)</p>
                    <p class="text-3xl font-bold text-gray-900">${{ number_format($wallet->available, 2) }}</p>
                </div>
            </div>

            <!-- Transaction History -->
            <h3 class="text-lg font-semibold leading-6 text-gray-900 mb-4">Transaction History</h3>
            <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                Type
                            </th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Date</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Amount</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Reference</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($transactions as $tx)
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                    {{ ucfirst($tx->tx_type) }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $tx->created_at->format('M d, Y H:i') }}
                                </td>
                                <td
                                    class="whitespace-nowrap px-3 py-4 text-sm font-medium {{ $tx->tx_type == 'deposit' ? 'text-green-600' : 'text-gray-900' }}">
                                    {{ $tx->tx_type == 'deposit' || $tx->tx_type == 'sell' ? '+' : '-' }}{{ number_format($tx->amount, 2) }}
                                    {{ $tx->currency }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm">
                                    @if($tx->status == 'completed')
                                        <span
                                            class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 ring-1 ring-inset ring-green-600/20">Completed</span>
                                    @elseif($tx->status == 'processing' || $tx->status == 'under_review')
                                        <span
                                            class="inline-flex items-center rounded-md bg-yellow-50 px-2 py-1 text-xs font-medium text-yellow-700 ring-1 ring-inset ring-yellow-600/20">{{ ucfirst($tx->status) }}</span>
                                    @elseif($tx->status == 'rejected' || $tx->status == 'failed')
                                        <span
                                            class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-medium text-red-700 ring-1 ring-inset ring-red-600/20">{{ ucfirst($tx->status) }}</span>
                                    @else
                                        <span class="text-gray-500 font-medium">{{ ucfirst($tx->status) }}</span>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ Str::limit($tx->external_ref, 20) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-gray-500">
                                    No transactions found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                @if($transactions->hasPages())
                    <div class="border-t border-gray-200 bg-gray-50 px-4 py-3 sm:px-6">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection