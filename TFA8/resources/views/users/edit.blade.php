@extends('layouts.app')

@section('title', 'Edit User - POS System')

@section('content')
<div class="py-10">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Page Heading -->
        <div class="mb-8">
            <a href="{{ route('users.index') }}"
               class="inline-flex items-center text-sm font-medium text-indigo-600 hover:text-indigo-800 mb-4">
                &larr; Back to Users
            </a>

            <h1 class="text-3xl font-bold text-gray-900">
                Edit User
            </h1>

            <p class="mt-2 text-gray-500">
                Update the user's account information and profile picture.
            </p>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">

            <div class="px-6 py-5 border-b border-gray-200 bg-gray-50">
                <h2 class="text-lg font-semibold text-gray-900">
                    User Information
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Fields marked with * are required.
                </p>
            </div>

            <form
                action="{{ route('users.update', $user->id) }}"
                method="POST"
                enctype="multipart/form-data"
                class="p-6 sm:p-8 space-y-6"
            >
                @csrf
                @method('PUT')

                <!-- Username -->
                <div>
                    <label for="username"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Username <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username', $user->username) }}"
                        maxlength="50"
                        required
                        autocomplete="username"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 px-4 @error('username') border-red-500 @enderror"
                    >

                    @error('username')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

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
                        value="{{ old('full_name', $user->full_name) }}"
                        maxlength="100"
                        required
                        autocomplete="name"
                        class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm py-3 px-4 @error('full_name') border-red-500 @enderror"
                    >

                    @error('full_name')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Profile Picture -->
                <div class="border-t border-gray-200 pt-6">

                    <h3 class="text-lg font-semibold text-gray-900 mb-4">
                        Profile Picture
                    </h3>

                    @if ($user->avatar)
                        <div class="mb-6 flex items-center gap-4">

                            <img
                                src="{{ asset('storage/' . $user->avatar) }}"
                                alt="Current profile picture"
                                class="w-24 h-24 rounded-full object-cover border border-gray-200 shadow-sm"
                            >

                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    Current Profile Picture
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Upload a new image to replace it.
                                </p>
                            </div>
                        </div>
                    @else
                        <div class="mb-6 flex items-center gap-4">

                            <img
                                src="{{ asset('images/default-avatar.svg') }}"
                                alt="Default profile picture"
                                class="w-24 h-24 rounded-full object-cover border border-gray-200"
                            >

                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    No Profile Picture
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    You can upload a profile picture below.
                                </p>
                            </div>
                        </div>
                    @endif

                    <label for="avatar"
                           class="block text-sm font-semibold text-gray-700 mb-2">
                        Upload New Profile Picture
                        <span class="text-xs font-normal text-gray-400">
                            (Optional)
                        </span>
                    </label>

                    <input
                        type="file"
                        id="avatar"
                        name="avatar"
                        accept="image/jpeg,image/png,image/webp"
                        class="block w-full text-sm text-gray-700 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none file:mr-4 file:py-3 file:px-4 file:border-0 file:bg-indigo-50 file:text-indigo-700 file:font-semibold hover:file:bg-indigo-100"
                    >

                    <p class="mt-2 text-xs text-gray-500">
                        Accepted formats: JPEG, PNG, and WebP.
                        Maximum file size: 2 MB.
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Leave this field empty to keep the existing profile picture.
                    </p>

                    @error('avatar')
                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Actions -->
                <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-6 border-t border-gray-200">

                    <a
                        href="{{ route('users.index') }}"
                        class="inline-flex justify-center items-center px-6 py-3 bg-white border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 hover:bg-gray-50 transition"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="inline-flex justify-center items-center px-6 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition"
                    >
                        Update User
                    </button>

                </div>
            </form>
        </div>
    </div>
</div>
@endsection
