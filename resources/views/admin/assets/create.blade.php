@extends('layouts.admin')

@section('header', 'Create New Asset (IPO)')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('admin.assets.index') }}" class="text-sm text-primary font-bold hover:text-blue-300">&larr; Back to
                Inventory</a>
        </div>

        <form method="POST" action="{{ route('admin.assets.store') }}"
            class="bg-white shadow-sm borderring-gray-800 rounded-xl md:col-span-2">
            @csrf
            <div class="px-4 py-6 sm:p-8">
                <div class="grid grid-cols-1 gap-x-6 gap-y-8 sm:grid-cols-6">

                    <div class="sm:col-span-4">
                        <label for="name" class="block text-sm font-medium leading-6 text-gray-900">Asset Name</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name"
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset  focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6"
                                placeholder="e.g. Virtual On-Ice Logos - Week 8 BOS@TOR">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="category_id" class="block text-sm font-medium leading-6 text-gray-900">Category</label>
                        <div class="mt-2">
                            <select id="category_id" name="category_id"
                                class="block w-full rounded-md border-0 bg-white border border-gray-200 shadow-sm py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-700 focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6">
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->category_id }}">{{ $cat->name }} ({{ $cat->code }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="season" class="block text-sm font-medium leading-6 text-gray-900">Season</label>
                        <div class="mt-2">
                            <input type="text" name="season" id="season" value="2025-2026"
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset  focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="game_date" class="block text-sm font-medium leading-6 text-gray-900">Game/Event
                            Date</label>
                        <div class="mt-2">
                            <input type="date" name="game_date" id="game_date"
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset  focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="initial_price" class="block text-sm font-medium leading-6 text-gray-900">Initial Price
                            (USD)</label>
                        <div class="mt-2">
                            <input type="number" step="0.01" name="initial_price" id="initial_price"
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset  focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6"
                                placeholder="0.00">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="total_shares" class="block text-sm font-medium leading-6 text-gray-900">Total Shares to
                            Issue</label>
                        <div class="mt-2">
                            <input type="number" name="total_shares" id="total_shares"
                                class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset  focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6"
                                placeholder="1000">
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-end gap-x-6 border-t border-white/10 px-4 py-4 sm:px-8">
                <button type="button" class="text-sm font-semibold leading-6 text-gray-900">Cancel</button>
                <button type="submit"
                    class="rounded-md bg-primary px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Create
                    Asset</button>
            </div>
        </form>
    </div>
@endsection