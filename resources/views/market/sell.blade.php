@extends('layouts.app')

@section('title', 'Sell Shares - NHL IceShares')

@section('content')
    @php
        $asset = $position->asset;
    @endphp
    <div class="max-w-xl mx-auto py-12">
        <div class="card bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-center mb-8 text-gray-900">Confirm Sale</h1>

            <div class="border-b border-gray-200 pb-4 mb-6">
                <div class="text-xs uppercase tracking-wider text-primary font-bold mb-1">Asset</div>
                <div class="text-2xl font-bold text-gray-900">{{ $asset->name }}</div>
                <div class="text-gray-500">{{ $asset->category->name }}</div>
            </div>

            <div class="flex justify-between items-center mb-8">
                <div>
                    <div class="text-sm text-gray-500">Current Market Price</div>
                    <div class="text-xl font-bold text-gray-900">
                        ${{ number_format($asset->current_price ?? $asset->initial_price, 2) }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Available Holdings</div>
                    <div class="text-xl font-bold text-gray-900">
                        {{ number_format($availableQuantity) }}
                        @if($pendingQuantity > 0)
                            <span class="text-sm text-gray-500">({{ $pendingQuantity }} Pending)</span>
                        @endif
                    </div>
                </div>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('market.sell', $position->position_id) }}">
                @csrf

                <div class="mb-6">
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity to Sell</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="{{ $availableQuantity }}" value="1"
                        required oninput="updateTotal()"
                        class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-8 flex justify-between items-center border border-gray-200">
                    <span class="font-bold text-gray-900">Estimated Value</span>
                    <span id="total-value"
                        class="text-2xl font-bold text-green-600">${{ number_format($asset->current_price ?? $asset->initial_price, 2) }}</span>
                </div>

                <p class="text-xs text-gray-500 mb-6 text-center">
                    Funds will be added to your wallet after admin approval. 20% of profits go to the NHL.
                </p>

                <button type="submit"
                    onclick="return confirm('Are you sure you want to sell these shares? This action cannot be undone.')"
                    class="w-full flex justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm hover:bg-red-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-600 mb-3">
                    Confirm Sell
                </button>
                <a href="{{ route('portfolio') }}"
                    class="block w-full text-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-50 transition">
                    Cancel
                </a>
            </form>
        </div>
    </div>

    <script>
        const price = {{ $asset->current_price ?? $asset->initial_price }};
        function updateTotal() {
            const qty = document.getElementById('quantity').value;
            const total = qty * price;
            document.getElementById('total-value').innerText = '$' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
@endsection