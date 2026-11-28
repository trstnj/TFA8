@extends('layouts.app')

@section('title', 'Customer Accounts - POS System')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                Customer Accounts
            </h1>
            <p class="mt-2 text-gray-500">
                Manage registered customers in your POS system.
            </p>
        </div>

        <a href="{{ route('customers.create') }}"
           class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
            + Add Customer
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-5 py-4 text-green-800">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Full Name</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Phone Number</th>
                        <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Action</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-100 bg-white">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-6 py-5 text-sm font-medium text-gray-900">
                                {{ $customer->full_name }}
                            </td>
                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $customer->email }}
                            </td>
                            <td class="px-6 py-5 text-sm text-gray-600">
                                {{ $customer->phone ?? 'Not provided' }}
                            </td>
                            <td class="px-6 py-5 text-right">
                                <a href="{{ route('customers.edit', $customer->id) }}"
                                   class="inline-flex rounded-lg bg-indigo-50 px-4 py-2 text-sm font-semibold text-indigo-700 hover:bg-indigo-100 transition">
                                    Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <p class="text-base font-semibold text-gray-700">
                                    No customers found
                                </p>
                                <p class="mt-2 text-sm text-gray-500">
                                    Add your first customer to get started.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
