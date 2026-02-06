@extends('layouts.app')

@section('title', 'Withdraw XRP - NHL IceShares')

@section('content')
    <div class="max-w-2xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Withdraw XRP</h1>

        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">
            <div class="flex justify-between items-center mb-6">
                <div>
                    <p class="text-gray-600 text-sm">Available Balance</p>
                    <p class="text-2xl font-bold text-gray-900">${{ number_format($wallet->available, 2) }}</p>
                </div>
                <div class="text-right">
                    <p class="text-blue-700 text-sm font-bold">1 XRP ≈ ${{ number_format($xrpPrice, 4) }}</p>
                </div>
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 p-3 rounded-md mb-6 text-sm">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('wallet.withdraw') }}">
                @csrf

                <div class="mb-6">
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">Destination XRP
                        Address</label>
                    <input type="text" name="address" id="address" required
                        class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                        placeholder="r...">
                </div>

                <div class="mb-6">
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount to Withdraw
                        (XRP)</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="number" name="amount" id="amount" step="0.000001" required
                            class="block w-full rounded-md border-0 bg-white py-1.5 pl-4 pr-12 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                            placeholder="0.00" oninput="calculateCost(this.value)">
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="text-gray-500 sm:text-sm">XRP</span>
                        </div>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">Cost: <span id="usd-cost"
                            class="text-gray-900 font-bold">$0.00</span></p>
                </div>

                <button type="submit"
                    class="flex w-full justify-center rounded-md bg-red-600 px-3 py-2 text-sm font-bold text-white shadow-sm border border-red-700/20 hover:bg-red-500 transition">Request
                    Withdrawal</button>
            </form>
        </div>
    </div>

    <script>
        const rate = {{ $xrpPrice }};
        function calculateCost(xrp) {
            const usd = xrp * rate;
            document.getElementById('usd-cost').innerText = '$' + usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
@endsection