@extends('layouts.admin')

@section('header', 'Financial Ledger')

@section('content')
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-bold text-gray-900 sm:pl-6">Date</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">User</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Type</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900 text-right">Amount</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Reference</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @forelse($transactions as $tx)
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-500 sm:pl-6">
                            {{ $tx->created_at->format('M d, Y H:i') }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900">
                            {{ $tx->user->first_name }} {{ $tx->user->last_name }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm font-medium">
                            <span class="{{ $tx->type === 'deposit' ? 'text-green-600' : 'text-red-600' }}">
                                {{ ucfirst($tx->type) }}
                            </span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm font-bold text-gray-900 text-right">
                            {{ number_format($tx->amount, 2) }} XRP
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 truncate max-w-xs">
                            {{ $tx->reference_id ?? 'N/A' }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <span
                                class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $tx->status === 'approved' ? 'bg-green-50 text-green-700 ring-green-600/20' : ($tx->status === 'rejected' ? 'bg-red-50 text-red-700 ring-red-600/20' : 'bg-yellow-50 text-yellow-700 ring-yellow-600/20') }}">
                                {{ ucfirst($tx->status) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-500 text-sm">
                            No financial transactions recorded yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $transactions->links() }}
        </div>
    </div>
@endsection