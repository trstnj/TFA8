@extends('layouts.app')

@section('title', 'Add Customer - POS System')

@section('content')
<div class="py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Heading -->
        <div class="mb-8">
            <a href="{{ route('customers.index') }}"
               class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 mb-4">
                &larr; Back to Customers
            </a>

            <h1 class="text-3xl font-bold text-gray-900">
                Add Customer
            </h1>

            <p class="mt-2 text-gray-500">
                Enter the new customer's information.
            </p>
        </div>

        <!-- Customer Form Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    Customer Information
                </h2>
                <p class="mt-1 text-sm text-gray-500">
                    Fields marked with * are required.
                </p>
            </div>

            <form action="{{ route('customers.store') }}"
                  method="POST"
                  class="p-6 sm:p-8 space-y-6">

                @csrf

                <!-- Full Name -->
                <div>
                    <label for="full_name"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Full Name <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="{{ old('full_name') }}"
                        maxlength="100"
                        required
                        autocomplete="name"
                        placeholder="Enter customer's full name"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 px-4 @error('full_name') border-red-500 @enderror"
                    >

                    @error('full_name')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Email -->
                <div>
                    <label for="email"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Email Address <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        maxlength="100"
                        required
                        autocomplete="email"
                        placeholder="example@email.com"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 px-4 @error('email') border-red-500 @enderror"
                    >

                    @error('email')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Phone Number -->
                <div>
                    <label for="phone"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Phone Number
                        <span class="text-xs font-normal text-gray-400">
                            (Optional)
                        </span>
                    </label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        maxlength="20"
                        autocomplete="tel"
                        placeholder="Enter phone number"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 px-4 @error('phone') border-red-500 @enderror"
                    >

                    @error('phone')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-2 text-xs text-gray-500">
                        You can leave this field blank.
                    </p>
                </div>

                <!-- Form Actions -->
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-6 border-t border-gray-200">

                    <a href="{{ route('customers.index') }}"
                       class="inline-flex justify-center items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex justify-center items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        Save Customer
                    </button>

                </div>
            </form>
        </div>

    </div>
</div>
@endsection
