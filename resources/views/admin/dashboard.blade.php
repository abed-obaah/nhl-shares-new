@extends('layouts.admin')

@section('header', 'Overview')

@section('content')
    <!-- Admin Stats Grid -->
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
        <!-- Pending KYC -->
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
            <p class="text-sm font-medium leading-6 text-gray-600">Pending KYC</p>
            <p class="mt-2 flex items-baseline gap-x-2">
                <span class="text-4xl font-bold tracking-tight text-gray-900">{{ $stats['pending_kyc'] }}</span>
                @if($stats['pending_kyc'] > 0)
                    <span
                        class="inline-flex items-center rounded-md bg-red-50 px-2 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20">Action
                        Required</span>
                @endif
            </p>
            <div class="mt-4">
                <a href="{{ route('admin.kyc.index') }}"
                    class="text-sm font-bold text-primary hover:text-primary/80 transition">View
                    requests &rarr;</a>
            </div>
        </div>

        <!-- Pending Deposits -->
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
            <p class="text-sm font-medium leading-6 text-gray-600">Pending Deposits</p>
            <p class="mt-2 flex items-baseline gap-x-2">
                <span class="text-4xl font-bold tracking-tight text-gray-900">{{ $stats['pending_deposits'] }}</span>
            </p>
            <div class="mt-4">
                <a href="{{ route('admin.wallet.index') }}"
                    class="text-sm font-bold text-primary hover:text-primary/80 transition">View approvals &rarr;</a>
            </div>
        </div>

        <!-- Pending Withdrawals -->
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
            <p class="text-sm font-medium leading-6 text-gray-600">Pending Withdrawals</p>
            <p class="mt-2 flex items-baseline gap-x-2">
                <span class="text-4xl font-bold tracking-tight text-gray-900">{{ $stats['pending_withdrawals'] }}</span>
            </p>
            <div class="mt-4">
                <a href="#" class="text-sm font-bold text-primary hover:text-primary/80 transition">View requests &rarr;</a>
            </div>
        </div>

        <!-- Total Users -->
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-gray-200">
            <p class="text-sm font-medium leading-6 text-gray-600">Total Users</p>
            <p class="mt-2 flex items-baseline gap-x-2">
                <span class="text-4xl font-bold tracking-tight text-gray-900">{{ $stats['total_users'] }}</span>
            </p>
            <div class="mt-4">
                <a href="{{ route('admin.users.index') }}"
                    class="text-sm font-bold text-primary hover:text-primary/80 transition">Manage users &rarr;</a>
            </div>
        </div>
    </div>

    <!-- Additional Admin Sections/Charts could go here -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Activity Section -->
        <div class="rounded-2xl bg-white shadow-sm border border-gray-200">
            <div class="border-b border-gray-100 px-6 py-4 flex justify-between items-center">
                <h3 class="text-base font-bold leading-6 text-gray-900">Recent System Activity</h3>
                <a href="#" class="text-sm font-bold text-primary hover:text-primary/80">View all</a>
            </div>
            <div class="p-6">
                <!-- Placeholder for activity log -->
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <h3 class="mt-2 text-sm font-bold text-gray-900">No recent activity</h3>
                    <p class="mt-1 text-sm text-gray-600">System events and admin actions will appear here.</p>
                </div>
            </div>
        </div>

        <!-- Quick Links / Status -->
        <div class="rounded-2xl bg-white shadow-sm border border-gray-200">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-base font-bold leading-6 text-gray-900">System Status</h3>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">System Status</span>
                    <span
                        class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/20">Operational</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Database</span>
                    <span
                        class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-600/20">Connected</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-sm text-gray-600">Last Backup</span>
                    <span class="text-sm text-gray-900 font-medium">2 hours ago</span>
                </div>
                <div class="mt-6 border-t border-gray-100 pt-4">
                    <button type="button"
                        class="w-full rounded-md bg-gray-50 px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm border border-gray-200 hover:bg-gray-100 transition">Run
                        System Diagnostic</button>
                </div>
            </div>
        </div>
    </div>
@endsection