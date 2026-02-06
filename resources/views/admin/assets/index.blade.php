@extends('layouts.admin')

@section('header', 'Inventory & Shares')

@section('content')
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-xl font-medium text-gray-900">Active Listings</h2>
        <a href="{{ route('admin.assets.create') }}"
            class="rounded-md bg-primary px-3.5 py-2.5 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Create
            New Asset (IPO)</a>
    </div>

    <div class="bg-white rounded-lg border border-gray-800 overflow-hidden">
        <table class="min-w-full divide-y divide-gray-800">
            <thead class="bg-white border border-gray-200 shadow-sm/50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 sm:pl-6">Asset Name
                    </th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Category</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Price</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Inventory</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900">Status</th>
                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                        <span class="sr-only">Actions</span>
                    </th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-800 bg-white">
                @forelse($assets as $asset)
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                            <div>
                                <div class="text-gray-900">{{ $asset->name }}</div>
                                <div class="text-xs text-gray-500">{{ $asset->season }} • {{ $asset->game_date->format('M d') }}
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                            {{ $asset->category->code }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900">
                            ${{ number_format($asset->initial_price, 2) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-300">
                            <div class="flex flex-col">
                                <span>{{ $asset->shares_available }} / {{ $asset->total_shares }}</span>
                                <div class="w-24 bg-gray-700 rounded-full h-1.5 mt-1">
                                    <div class="bg-blue-500 h-1.5 rounded-full"
                                        style="width: {{ 100 - ($asset->shares_available / $asset->total_shares * 100) }}%">
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <span
                                class="inline-flex items-center rounded-md bg-green-50 px-2 py-1 text-xs font-medium text-green-700 font-bold ring-1 ring-inset ring-green-600/20">
                                {{ ucfirst($asset->status) }}
                            </span>
                        </td>
                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                            <a href="#" class="text-primary font-bold hover:text-blue-300">Edit</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-600 text-sm">
                            No active asset listings. Create one to get started.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection