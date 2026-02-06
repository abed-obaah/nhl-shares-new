@extends('layouts.admin')

@section('header', 'Sell Orders')

@section('content')
    <div class="bg-white rounded-lg border border-gray-800 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-800">
            <thead class="bg-white border border-gray-200 shadow-sm/50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">User</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Asset</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Qty / Held</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Gross</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Est. Comm (20%)</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Est. Net</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800 bg-white">
                @forelse($orders as $order)
                    @php
                        $price = $order->limit_price ?? $order->asset->initial_price;
                        $gross = $price * $order->quantity;
                        $cost = ($order->cost_basis ?? 0) * $order->quantity;
                        $profit = $gross - $cost;
                        $comm = $profit > 0 ? $profit * 0.20 : 0;
                        $net = $gross - $comm;

                        $holding = $order->user->positions->where('asset_id', $order->asset_id)->first();
                        $totalHeld = $holding ? $holding->quantity : 0;
                    @endphp
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                            <div class="flex items-center">
                                <div>
                                    <div class="font-medium text-gray-900">{{ $order->user->first_name }}
                                        {{ $order->user->last_name }}</div>
                                    <div class="text-xs text-gray-500">{{ $order->created_at->format('M d, H:i') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            {{ $order->asset->name }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900">
                            <span class="font-bold border-b border-gray-600">{{ number_format($order->quantity) }}</span>
                            <span class="text-gray-500 text-xs block">of {{ number_format($totalHeld) }} owned</span>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            ${{ number_format($gross, 2) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-yellow-500">
                            ${{ number_format($comm, 2) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm font-bold text-green-700 font-bold">
                            ${{ number_format($net, 2) }}
                        </td>
                        <td
                            class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6 flex justify-end gap-2">
                            <form action="{{ route('admin.orders.approve', $order->order_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-green-700 font-bold hover:text-green-300">Approve</button>
                            </form>
                            <span class="text-gray-600">|</span>
                            <form action="{{ route('admin.orders.reject', $order->order_id) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-red-400 hover:text-red-300">Reject</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-600 text-sm">
                            <h3 class="mt-2 text-sm font-semibold text-gray-900">No pending sell orders</h3>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection