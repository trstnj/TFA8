<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Welcome Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-8">
                <div class="p-6 sm:p-8">
                    <h1 class="text-2xl font-bold text-gray-900">
                        Welcome to the POS System!
                    </h1>

                    <p class="mt-2 text-gray-600">
                        You're logged in! Manage your customer
                        and user accounts using the options below.
                    </p>
                </div>
            </div>

            <!-- Management Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <!-- Customer Accounts -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-lg mb-5">
                            <svg class="w-6 h-6 text-indigo-600"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H2v-2a4 4 0 014-4h1m9-7a4 4 0 11-8 0 4 4 0 018 0zm-8 7a4 4 0 100-8 4 4 0 000 8z"/>
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900">
                            Customer Accounts
                        </h3>

                        <p class="mt-2 text-gray-600">
                            View, add, and edit customer information
                            in your POS system.
                        </p>

                        <a href="{{ route('customers.index') }}"
                           class="inline-flex items-center justify-center mt-6 px-5 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-indigo-700 transition">
                            Manage Customers
                        </a>
                    </div>
                </div>

                <!-- User Accounts -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 sm:p-8">
                        <div class="flex items-center justify-center w-12 h-12 bg-indigo-100 rounded-lg mb-5">
                            <svg class="w-6 h-6 text-indigo-600"
                                 fill="none"
                                 stroke="currentColor"
                                 viewBox="0 0 24 24">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      stroke-width="2"
                                      d="M12 4a4 4 0 110 8 4 4 0 010-8zm-7 16v-2a7 7 0 0114 0v2H5z"/>
                            </svg>
                        </div>

                        <h3 class="text-xl font-semibold text-gray-900">
                            User Accounts
                        </h3>

                        <p class="mt-2 text-gray-600">
                            Manage staff accounts, usernames,
                            full names, and profile pictures.
                        </p>

                        <a href="{{ route('users.index') }}"
                           class="inline-flex items-center justify-center mt-6 px-5 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-indigo-700 transition">
                            Manage Users
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>
