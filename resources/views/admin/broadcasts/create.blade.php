@extends('layouts.admin')

@section('header', 'Send New Broadcast')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="md:flex md:items-center md:justify-between mb-8">
            <div class="min-w-0 flex-1">
                <h2 class="text-2xl font-bold leading-7 text-gray-900 sm:truncate sm:text-3xl sm:tracking-tight">
                    New Broadcast Message
                </h2>
                <p class="mt-1 text-sm text-gray-500">This message will be visible to all users on their dashboard.</p>
            </div>
        </div>

        <div class="bg-white shadow sm:rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <form action="{{ route('admin.broadcasts.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 gap-y-6">
                        <div>
                            <label for="type" class="block text-sm font-medium leading-6 text-gray-900">Message Type</label>
                            <select id="type" name="type"
                                class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6">
                                <option value="info">Information (Blue)</option>
                                <option value="warning">Warning (Yellow/Gold)</option>
                                <option value="success">Success (Green)</option>
                            </select>
                        </div>

                        <div>
                            <label for="title" class="block text-sm font-medium leading-6 text-gray-900">Title</label>
                            <input type="text" name="title" id="title" required
                                class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                                placeholder="System Maintenance">
                        </div>

                        <div>
                            <label for="content" class="block text-sm font-medium leading-6 text-gray-900">Message Content
                                Content</label>
                            <textarea id="content" name="content" rows="5" required
                                class="mt-2 block w-full rounded-md border-0 py-1.5 text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 placeholder:text-gray-400 focus:ring-2 focus:ring-inset focus:ring-primary sm:text-sm sm:leading-6"
                                placeholder="Enter the message body here..."></textarea>
                        </div>
                    </div>

                    <div class="mt-6 flex items-center justify-end gap-x-6">
                        <a href="{{ route('admin.broadcasts.index') }}"
                            class="text-sm font-semibold leading-6 text-gray-900">Cancel</a>
                        <button type="submit"
                            class="rounded-md bg-primary px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm hover:bg-primary-hover focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                            Broadcast Message
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection