@extends('layouts.app')

@section('title', 'Buy Shares - NHL IceShares')

@section('content')
    <div class="max-w-xl mx-auto py-12">
        <div class="card bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">
            <h1 class="text-2xl font-bold text-center mb-8 text-gray-900">Confirm Purchase</h1>

            <div class="border-b border-gray-200 pb-4 mb-6">
                <div class="text-xs uppercase tracking-wider text-primary font-bold mb-1">Asset</div>
                <div class="text-2xl font-bold text-gray-900">{{ $asset->name }}</div>
                <div class="text-gray-500">{{ $asset->category->name }}</div>
            </div>

            <div class="flex justify-between items-center mb-8">
                <div>
                    <div class="text-sm text-gray-500">Price per Share</div>
                    <div class="text-xl font-bold text-gray-900">${{ number_format($asset->initial_price, 2) }}</div>
                </div>
                <div class="text-right">
                    <div class="text-sm text-gray-500">Available</div>
                    <div class="text-xl font-bold text-gray-900">{{ number_format($asset->shares_available) }}</div>
                </div>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 rounded-md p-4 mb-6 text-red-700 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('market.buy', $asset->asset_id) }}">
                @csrf

                <div class="mb-6">
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">Quantity</label>
                    <input type="number" id="quantity" name="quantity" min="1" max="{{ $asset->shares_available }}"
                        value="1" required oninput="updateTotal()"
                        class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                </div>

                <div class="bg-gray-50 rounded-lg p-4 mb-8 flex justify-between items-center border border-gray-200">
                    <span class="font-bold text-gray-900">Total Cost</span>
                    <span id="total-cost"
                        class="text-2xl font-bold text-primary">${{ number_format($asset->initial_price, 2) }}</span>
                </div>

                <p class="text-xs text-gray-500 mb-6 text-center">
                    By confirming, you agree to the Terms of Service. Funds will be deducted from your wallet immediately.
                </p>

                <button type="submit"
                    class="w-full flex justify-center rounded-md bg-primary px-3 py-2 text-sm font-bold text-gray-900 shadow-sm hover:bg-primary/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary mb-3">
                    Confirm Purchase
                </button>
                <a href="{{ route('marketplace') }}"
                    class="block w-full text-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-900 hover:bg-gray-50 transition">
                    Cancel
                </a>
            </form>
        </div>
    </div>

    <script>
        const price = {{ $asset->initial_price }};
        function updateTotal() {
            const qty = document.getElementById('quantity').value;
            const total = qty * price;
            document.getElementById('total-cost').innerText = '$' + total.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
@endsection