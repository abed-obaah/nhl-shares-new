@extends('layouts.app')

@section('title', 'My Portfolio - NHL IceShares')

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
                                        aria-current="page">Portfolio</a>
                                </div>
                            </li>
                        </ol>
                    </nav>
                    <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">My
                        Portfolio</h2>
                </div>
                <div class="mt-4 flex md:ml-4 md:mt-0">
                    <a href="{{ route('marketplace') }}"
                        class="inline-flex items-center rounded-md bg-primary px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">Buy
                        More Shares</a>
                </div>
            </div>

            <!-- Portfolio Summary -->
            <dl class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-3 mb-8">
                <div class="overflow-hidden rounded-lg bg-white shadow-sm border border-gray-200">
                    <div class="px-4 py-5 sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500 uppercase tracking-wide">Total Asset Value
                        </dt>
                        <dd class="mt-1 text-3xl font-bold tracking-tight text-gray-900">
                            ${{ number_format($portfolioValue, 2) }}</dd>
                    </div>
                </div>
                <div class="overflow-hidden rounded-lg bg-white shadow-sm border border-gray-200">
                    <div class="px-4 py-5 sm:p-6">
                        <dt class="truncate text-sm font-medium text-gray-500 uppercase tracking-wide">Total Positions</dt>
                        <dd class="mt-1 text-3xl font-bold tracking-tight text-gray-900">{{ $positions->count() }}</dd>
                    </div>
                </div>
            </dl>

            <!-- Detailed Holdings -->
            <div class="bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
                <div class="px-4 py-5 sm:px-6 border-b border-gray-200">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">Current Holdings</h3>
                </div>
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">
                                Asset Name</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Category</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Quantity</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Avg Cost</th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Current Price
                            </th>
                            <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Total Value
                            </th>
                            <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                <span class="sr-only">Actions</span>
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        @forelse($positions as $pos)
                            @php
                                $currentPrice = $pos->asset->initial_price * 1.10; // Mock current price
                                $totalValue = $currentPrice * $pos->quantity;
                                $costBasis = $pos->cost_basis ?? 0;
                                $invested = $costBasis * $pos->quantity;
                                $gainLoss = $totalValue - $invested;
                                $gainLossPercent = $invested > 0 ? ($gainLoss / $invested) * 100 : 0;
                            @endphp
                            <tr>
                                <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                    {{ $pos->asset->name }}
                                    <div class="text-xs text-gray-500">{{ $pos->asset->season }}</div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500">
                                    {{ $pos->asset->category->name }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                    {{ $pos->quantity }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                    ${{ number_format($pos->cost_basis, 2) }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900">
                                    ${{ number_format($currentPrice, 2) }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-gray-900">
                                    ${{ number_format($totalValue, 2) }}
                                    <div class="text-xs {{ $gainLoss >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ $gainLoss >= 0 ? '+' : '' }}{{ number_format($gainLoss, 2) }}
                                        ({{ number_format($gainLossPercent, 1) }}%)
                                    </div>
                                </td>
                                <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                    <a href="{{ route('market.show_sell', $pos->position_id) }}"
                                        class="text-primary hover:text-primary/80">Sell</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-gray-500">
                                    Your portfolio is empty.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection