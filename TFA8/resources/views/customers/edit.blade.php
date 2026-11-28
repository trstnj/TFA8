@extends('layouts.app')

@section('title', 'Edit Customer - POS System')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Page Heading -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            Edit Customer
        </h1>
        <p class="mt-2 text-gray-500">
            Update the customer's account information.
        </p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">

        <div class="px-6 py-6 bg-gray-50 border-b border-gray-200">
            <h2 class="text-xl font-semibold text-gray-900">
                Customer Information
            </h2>
            <p class="mt-1 text-sm text-gray-500">
                Fields marked with * are required.
            </p>
        </div>

        <form
            action="{{ route('customers.update', $customer->id) }}"
            method="POST"
            class="p-6 sm:p-8 space-y-6"
        >
            @csrf
            @method('PUT')

            <!-- Full Name -->
            <div>
                <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">
                    Full Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name', $customer->full_name) }}"
                    maxlength="100"
                    required
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >

                @error('full_name')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                    Email Address <span class="text-red-500">*</span>
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email', $customer->email) }}"
                    maxlength="100"
                    required
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >

                @error('email')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Phone Number -->
            <div>
                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                    Phone Number
                    <span class="text-gray-400 font-normal">(Optional)</span>
                </label>

                <input
                    type="text"
                    id="phone"
                    name="phone"
                    value="{{ old('phone', $customer->phone) }}"
                    maxlength="20"
                    class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                >

                <p class="mt-2 text-xs text-gray-500">
                    You can leave this field blank.
                </p>

                @error('phone')
                    <p class="mt-2 text-sm text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Actions -->
            <div class="flex flex-wrap justify-end gap-3 border-t border-gray-200 pt-6">

                <a
                    href="{{ route('customers.index') }}"
                    class="inline-flex items-center justify-center px-6 py-3 bg-white border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50 transition"
                >
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center px-6 py-3 bg-indigo-600 text-white rounded-lg text-sm font-semibold hover:bg-indigo-700 transition"
                >
                    Update Customer
                </button>

            </div>
        </form>
    </div>
</div>
@endsection
