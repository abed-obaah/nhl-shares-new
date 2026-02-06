@extends('layouts.app')

@section('title', 'Dashboard - NHL IceShares')

@section('content')
    <!-- Dashboard Header -->
    <!-- Dashboard Header -->
    <div class="mb-8">
        <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
            Ownership Control Center
        </h2>
        <p class="mt-1 text-sm text-gray-600">Track, manage, and grow your holdings as the season evolves.</p>
    </div>

    @if(is_null($user->kyc_status) || $user->kyc_status === 'pending' || $user->kyc_status === 'rejected')
        <div class="mb-8 rounded-2xl bg-amber-50 p-4 border border-amber-200 shadow-sm">
            <div class="flex">
                <div class="flex-shrink-0">
                    <svg class="h-5 w-5 text-amber-500" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M8.485 2.495c.673-1.167 2.357-1.167 3.03 0l6.28 10.875c.673 1.167-.17 2.625-1.516 2.625H3.72c-1.347 0-2.189-1.458-1.515-2.625L8.485 2.495zM10 5a.75.75 0 01.75.75v3.5a.75.75 0 01-1.5 0v-3.5A.75.75 0 0110 5zm0 9a1 1 0 100-2 1 1 0 000 2z"
                            clip-rule="evenodd" />
                    </svg>
                </div>
                <div class="ml-3">
                    <h3 class="text-sm font-bold text-amber-900">Action Required</h3>
                    <div class="mt-2 text-sm text-amber-700 font-medium">
                        <p>Complete your identity verification to unlock full trading features.</p>
                    </div>
                    <div class="mt-4">
                        <div class="-mx-2 -my-1.5 flex">
                            <a href="{{ route('verification.notice') }}"
                                class="rounded-md bg-primary px-3 py-2 text-sm font-bold text-gray-900 hover:bg-primary-hover focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 transition">Complete
                                Verification &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <!-- Main Portfolio Card (Spans 2 cols) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Total Balance -->
            <div class="relative overflow-hidden rounded-2xl bg-white p-8 shadow-sm border border-gray-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-500">Total Portfolio Value</p>
                        <p class="mt-2 text-4xl font-bold tracking-tight text-gray-900">
                            ${{ number_format($portfolioValue, 2) }}</p>
                        <div class="mt-4 flex items-center gap-2">
                            <span
                                class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-bold text-green-700 ring-1 ring-inset ring-green-600/20">
                                +12.5%
                            </span>
                            <span class="text-sm text-gray-500">from last month</span>
                        </div>
                    </div>
                    <!-- Decorative Element (Mock Graph) -->
                    <div class="hidden sm:block">
                        <svg class="h-16 w-32 text-primary/20" viewBox="0 0 100 50" preserveAspectRatio="none">
                            <path d="M0 50 L10 45 L20 48 L30 40 L40 42 L50 35 L60 38 L70 30 L80 32 L90 25 L100 20 V50 Z"
                                fill="currentColor" />
                            <path d="M0 50 L10 45 L20 48 L30 40 L40 42 L50 35 L60 38 L70 30 L80 32 L90 25 L100 20"
                                stroke="currentColor" stroke-width="2" fill="none" class="text-primary" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <!-- Shares Owned -->
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
                    <dt class="truncate text-sm font-medium text-gray-500">Shares Owned</dt>
                    <dd class="mt-2 text-3xl font-bold tracking-tight text-gray-900">{{ $positions->sum('quantity') }}</dd>
                </div>

                <!-- Portfolio Category -->
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
                    <dt class="truncate text-sm font-medium text-gray-500">Portfolio Category</dt>
                    @php
                        // Determine dominant category
                        $categories = $positions->groupBy('asset.category.name')->map->count()->sortDesc();
                        $topCategory = $categories->keys()->first() ?? 'N/A';
                    @endphp
                    <dd class="mt-2 text-xl font-bold tracking-tight text-gray-900">{{ $topCategory }}</dd>
                </div>

                <!-- Current Value -->
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
                    <dt class="truncate text-sm font-medium text-gray-500">Current Value</dt>
                    <dd class="mt-2 text-3xl font-bold tracking-tight text-gray-900">
                        ${{ number_format($portfolioValue, 0) }}
                    </dd>
                    <div class="mt-1 flex items-baseline md:block lg:flex">
                        <div class="flex items-baseline text-sm font-bold text-green-600">
                            Up 3x
                        </div>
                    </div>
                </div>

                <!-- Available For Resale -->
                <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
                    <dt class="truncate text-sm font-medium text-gray-500">Available For Resale</dt>
                    <dd class="mt-2 text-3xl font-bold tracking-tight text-gray-900">
                        {{ $positions->count() > 0 ? 'Yes' : 'No' }}
                    </dd>
                </div>
            </div>

            <!-- Recent Activity (Positions for now) -->
            <div class="rounded-2xl bg-white shadow-sm border border-gray-200 overflow-hidden">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-base font-bold leading-6 text-gray-900">Your Assets</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full whitespace-nowrap text-left text-sm">
                        <thead class="bg-gray-50 text-gray-500">
                            <tr>
                                <th scope="col" class="px-6 py-3 font-semibold">Asset</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Qty</th>
                                <th scope="col" class="px-6 py-3 font-semibold">Avg Cost</th>
                                <th scope="col" class="px-6 py-3 font-semibold text-right">Value</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($positions as $pos)
                                <tr>
                                    <td class="px-6 py-4 font-bold text-gray-900">{{ $pos->asset->name }}</td>
                                    <td class="px-6 py-4 text-gray-600">{{ $pos->quantity }}</td>
                                    <td class="px-6 py-4 text-gray-600">${{ number_format($pos->average_buy_price, 2) }}</td>
                                    <td class="px-6 py-4 text-right font-bold text-gray-900">
                                        ${{ number_format($pos->quantity * ($pos->asset->initial_price * 1.1), 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">
                                        No assets found. <a href="{{ route('marketplace') }}"
                                            class="text-primary hover:text-primary-hover font-bold">Start investing</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Sidebar / Quick Widgets -->
        <div class="space-y-6">
            <!-- Quick Actions -->
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
                <h3 class="text-base font-bold text-gray-900 mb-4">Quick Actions</h3>
                <div class="grid grid-cols-2 gap-3">
                    <a href="{{ route('wallet.deposit') }}"
                        class="flex flex-col items-center justify-center rounded-xl bg-gray-50 p-4 hover:bg-gray-100 transition border border-gray-100">
                        <div class="mb-2 rounded-full bg-primary/20 p-2 text-primary">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-gray-700">Deposit</span>
                    </a>
                    <a href="{{ route('marketplace') }}"
                        class="flex flex-col items-center justify-center rounded-xl bg-gray-50 p-4 hover:bg-gray-100 transition border border-gray-100">
                        <div class="mb-2 rounded-full bg-green-500/20 p-2 text-green-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.153 5.153" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-gray-700">Buy</span>
                    </a>
                </div>
            </div>

            <!-- Market Trends (Mock) -->
            <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-base font-bold text-gray-900">Market Trends</h3>
                    <span class="text-xs text-primary font-bold">Live</span>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center justify-between border-b border-gray-50 pb-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="h-8 w-8 rounded-full bg-primary flex items-center justify-center text-xs font-bold text-gray-900">
                                NY</div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Rangers</p>
                                <p class="text-xs text-gray-500 font-medium">IPO</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">$120.50</p>
                            <p class="text-xs text-green-600 font-bold">+2.4%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between border-b border-gray-50 pb-3">
                        <div class="flex items-center gap-3">
                            <div
                                class="h-8 w-8 rounded-full bg-primary flex items-center justify-center text-xs font-bold text-gray-900">
                                TO</div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Maple Leafs</p>
                                <p class="text-xs text-gray-500 font-medium">IPO</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">$115.00</p>
                            <p class="text-xs text-green-600 font-bold">+1.8%</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div
                                class="h-8 w-8 rounded-full bg-primary flex items-center justify-center text-xs font-bold text-gray-900">
                                ED</div>
                            <div>
                                <p class="text-sm font-bold text-gray-900">Oilers</p>
                                <p class="text-xs text-gray-500 font-medium">IPO</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900">$98.20</p>
                            <p class="text-xs text-red-600 font-bold">-0.5%</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection