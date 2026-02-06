@extends('layouts.admin')

@section('header', 'User Management')

@section('content')
    <div class="space-y-6">
        <!-- Filters -->
        <div class="flex gap-4 items-center bg-gray-50 p-4 border-b border-gray-200">
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex-1 flex gap-4">
                <div class="relative flex-1 max-w-sm">
                    <input type="text" name="search" value="{{ request('search') }}"
                        class="block w-full rounded-md border-0 bg-white py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-600 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                        placeholder="Search name or email...">
                </div>
                <select name="status" onchange="this.form.submit()"
                    class="block rounded-md border-0 bg-white py-1.5 pl-3 pr-10 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                    <option value="">All KYC Status</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
                <button type="submit"
                    class="rounded-md bg-primary px-4 py-2 text-sm font-bold text-gray-900 shadow-sm hover:bg-primary/80 transition">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('admin.users.index') }}"
                        class="rounded-md bg-white border border-gray-300 px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 transition">Clear</a>
                @endif
            </form>
        </div>

        <!-- Table -->
        <div class="bg-white rounded-lg border border-gray-200 shadow-sm overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-bold text-gray-900 sm:pl-6">User
                        </th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Role/Team</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">KYC Status</th>
                        <th scope="col" class="px-3 py-3.5 text-left text-sm font-bold text-gray-900">Joined</th>
                        <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                            <span class="sr-only">Actions</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($users as $user)
                                    <tr>
                                        <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 sm:pl-6">
                                            <div class="flex items-center">
                                                <div
                                                    class="h-10 w-10 flex-shrink-0 rounded-full bg-gray-100 flex items-center justify-center text-primary font-bold">
                                                    {{ substr($user->first_name, 0, 1) }}{{ substr($user->last_name, 0, 1) }}
                                                </div>
                                                <div class="ml-4">
                                                    <div class="font-bold text-gray-900">{{ $user->first_name }} {{ $user->last_name }}
                                                    </div>
                                                    <div class="text-gray-500">{{ $user->email }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                            @php
                                                $roleClasses = [
                                                    'admin' => 'text-purple-700 bg-purple-50 ring-purple-600/20',
                                                    'ops' => 'text-blue-700 bg-blue-50 ring-blue-600/20',
                                                    'compliance' => 'text-orange-700 bg-orange-50 ring-orange-600/20',
                                                    'user' => 'text-gray-900 bg-gray-50 ring-gray-600/20',
                                                ];
                                                $roleLabels = [
                                                    'admin' => 'Admin',
                                                    'ops' => 'Operations',
                                                    'compliance' => 'Compliance',
                                                    'user' => 'Investor',
                                                ];
                                                $roleClass = $roleClasses[$user->role] ?? $roleClasses['user'];
                                                $roleLabel = $roleLabels[$user->role] ?? $roleLabels['user'];
                                            @endphp
                         <span
                                                class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $roleClass }}">
                                                {{ $roleLabel }}
                                            </span>
                                            <div class="text-xs text-gray-500 mt-1">{{ $user->team_preference ?? 'No Team' }}</div>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm">
                                            @php
                                                $statusClasses = [
                                                    'pending' => 'bg-yellow-50 text-yellow-700 ring-yellow-600/20',
                                                    'approved' => 'bg-green-50 text-green-700 ring-green-600/20',
                                                    'rejected' => 'bg-red-50 text-red-700 ring-red-600/20',
                                                    'default' => 'bg-gray-50 text-gray-600 ring-gray-200'
                                                ];
                                                $class = $statusClasses[$user->kyc_status] ?? $statusClasses['default'];
                                            @endphp
                                            <span
                                                class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium ring-1 ring-inset {{ $class }}">
                                                {{ ucfirst($user->kyc_status) }}
                                            </span>
                                        </td>
                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600">
                                            {{ $user->created_at->format('M d, Y') }}
                                        </td>
                                        <td class="relative whitespace-nowrap py-4 pl-3 pr-4 text-right text-sm font-bold sm:pr-6">
                                            <a href="{{ route('admin.users.show', $user->user_id) }}"
                                                class="text-primary hover:text-primary/80">View<span class="sr-only">,
                                                    {{ $user->first_name }}</span></a>
                                        </td>
                                    </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-gray-500 text-sm">
                                No users found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="mt-4">
            {{ $users->links() }}
        </div>
    </div>
@endsection