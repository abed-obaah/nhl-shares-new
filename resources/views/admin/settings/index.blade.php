@extends('layouts.admin')

@section('header', 'System Settings')

@section('content')
    <div class="max-w-4xl">
        <form method="POST" action="{{ route('admin.settings.update') }}">
            @csrf
            <div class="bg-white border border-gray-200 shadow-sm border rounded-2xl overflow-hidden mb-6">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h3 class="text-base font-semibold leading-6 text-gray-900">XRP Integration Settings</h3>
                </div>
                <div class="px-6 py-6 space-y-6">
                    <div>
                        <label for="xrp_price_link" class="block text-sm font-medium leading-6 text-gray-900">XRP Live Price
                            API Link</label>
                        <div class="mt-2 text-xs text-gray-600 mb-2">The system will GET this URL to parse the current XRP
                            price. Ensure it returns JSON.</div>
                        <input type="text" name="xrp_price_link" id="xrp_price_link"
                            value="{{ \App\Models\SystemSetting::get('xrp_price_link') }}"
                            class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset  focus:ring-2 focus:ring-inset focus:ring-blue-500 sm:text-sm sm:leading-6">
                    </div>

                    <div>
                        <label for="site_name" class="block text-sm font-medium leading-6 text-gray-900">Site Name</label>
                        <input type="text" name="site_name" id="site_name"
                            value="{{ \App\Models\SystemSetting::get('site_name', 'NHL IceShares') }}"
                            class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                    </div>

                    <div>
                        <label for="maintenance_mode" class="block text-sm font-medium leading-6 text-gray-900">Maintenance
                            Mode</label>
                        <select name="maintenance_mode" id="maintenance_mode"
                            class="block w-full rounded-md border-0 bg-gray-50 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                            <option value="0" {{ \App\Models\SystemSetting::get('maintenance_mode') == '0' ? 'selected' : '' }}>Disabled (Site Live)</option>
                            <option value="1" {{ \App\Models\SystemSetting::get('maintenance_mode') == '1' ? 'selected' : '' }}>Enabled (Admin Only)</option>
                        </select>
                    </div>
                </div>
                <div class="px-6 py-4 bg-gray-50 flex justify-end">
                    <button type="submit"
                        class="rounded-md bg-primary px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary/80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-blue-600">Save
                        Settings</button>
                </div>
            </div>
        </form>
    </div>
@endsection