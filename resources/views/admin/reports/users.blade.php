@extends('layouts.admin')

@section('header', 'User Activity Report')

@section('content')
    <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-bold text-gray-900 sm:pl-6">User</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Role</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Transactions</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Positions</th>
                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">KYC</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 bg-white">
                @foreach($users as $user)
                    <tr>
                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                            <div>{{ $user->first_name }} {{ $user->last_name }}</div>
                            <div class="text-xs text-gray-500">{{ $user->email }}</div>
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                            {{ ucfirst($user->role) }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 text-center">
                            {{ $user->transactions_count }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 text-center">
                            {{ $user->positions_count }}
                        </td>
                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <span
                                class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $user->kyc_status === 'approved' ? 'bg-green-50 text-green-700 ring-green-600/20' : 'bg-gray-50 text-gray-600 ring-gray-200' }}">
                                {{ ucfirst($user->kyc_status) }}
                            </span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="px-4 py-3 border-t border-gray-200">
            {{ $users->links() }}
        </div>
    </div>
@endsection