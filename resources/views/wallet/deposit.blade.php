@extends('layouts.app')

@section('title', 'Deposit XRP - NHL IceShares')

@section('content')
    <div class="max-w-2xl mx-auto py-10 px-4">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Deposit XRP</h1>

        <div class="bg-white border border-gray-200 rounded-2xl p-8 shadow-sm">
            <!-- Price Ticker -->
            <div class="bg-blue-500/10 border border-blue-500/20 rounded-lg p-4 mb-8 flex items-center justify-between">
                <div>
                    <span class="text-blue-400 text-sm uppercase tracking-wider font-semibold">Live XRP Price</span>
                    <div class="text-2xl font-bold text-gray-900 mt-1">${{ number_format($xrpPrice, 4) }} USD</div>
                </div>
                <div class="text-right">
                    <span class="text-gray-500 text-xs">Updates realtime</span>
                </div>
            </div>

            <p class="text-gray-600 mb-6">
                Send XRP to the address below. Your wallet will be credited in USD based on the market price at the time of
                approval.
            </p>

            <!-- Wallet Address Mock -->
            <div class="bg-gray-50 rounded-lg p-4 mb-6 border border-gray-200 text-center">
                <p class="text-xs text-gray-500 uppercase tracking-widest mb-2">Deposit Address (XRP Network)</p>
                <code class="text-lg font-mono text-green-700 font-bold select-all">rIceSharesWalletAddressXRP</code>
                <p class="text-xs text-red-600 mt-2">Destination Tag: <span
                        class="text-gray-900 font-bold">{{ Auth::id() }}</span> (Required)</p>
            </div>

            <form method="POST" action="{{ route('wallet.deposit.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-6">
                    <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">Amount Sent (XRP)</label>
                    <div class="relative rounded-md shadow-sm">
                        <input type="number" name="amount" id="amount" step="0.000001" required
                            class="block w-full rounded-md border-0 bg-white py-1.5 pl-4 pr-12 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                            placeholder="0.00" oninput="calculateUsd(this.value)">
                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-3">
                            <span class="text-gray-500 sm:text-sm">XRP</span>
                        </div>
                    </div>
                    <p class="mt-2 text-sm text-gray-600">Est. Value: <span id="usd-preview"
                            class="text-green-700 font-bold">$0.00</span></p>
                </div>

                <div class="mb-6">
                    <label for="proof" class="block text-sm font-medium text-gray-700 mb-2">Upload Payment Proof</label>
                    <input type="file" name="proof" id="proof" required class="block w-full text-sm text-gray-600
                                            file:mr-4 file:py-2 file:px-4
                                            file:rounded-md file:border-0
                                            file:text-sm file:font-bold
                                            file:bg-primary file:text-gray-900
                                            hover:file:bg-primary/80 transition">
                </div>

                <button type="submit"
                    class="flex w-full justify-center rounded-md bg-primary px-3 py-2 text-sm font-bold text-gray-900 shadow-sm border border-primary/20 hover:bg-primary/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary transition">Submit
                    Deposit</button>
            </form>
        </div>
    </div>

    <script>
        const rate = {{ $xrpPrice }};
        function calculateUsd(xrp) {
            const usd = xrp * rate;
            document.getElementById('usd-preview').innerText = '$' + usd.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
    </script>
@endsection