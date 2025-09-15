@extends('layouts.app')

@section('content')

  <div class="max-w-md w-full bg-white rounded-lg shadow-md p-8">
    <h2 class="text-3xl font-bold mb-6 text-center text-gray-900">{{ __('Register') }}</h2>

    <form method="POST" action="{{ route('register') }}" class="space-y-6" novalidate>
      @csrf

      <!-- Name -->
      <div>
        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Name') }}</label>
        <input
          id="name"
          name="name"
          type="text"
          value="{{ old('name') }}"
          required
          autocomplete="name"
          autofocus
          class="block w-full rounded-md border @error('name') border-red-500 @else border-gray-300 @enderror px-3 py-2 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
        @error('name')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email Address') }}</label>
        <input
          id="email"
          name="email"
          type="email"
          value="{{ old('email') }}"
          required
          autocomplete="email"
          class="block w-full rounded-md border @error('email') border-red-500 @else border-gray-300 @enderror px-3 py-2 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
        @error('email')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Password') }}</label>
        <input
          id="password"
          name="password"
          type="password"
          required
          autocomplete="new-password"
          class="block w-full rounded-md border @error('password') border-red-500 @else border-gray-300 @enderror px-3 py-2 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
        @error('password')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Confirm Password -->
      <div>
        <label for="password-confirm" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Confirm Password') }}</label>
        <input
          id="password-confirm"
          name="password_confirmation"
          type="password"
          required
          autocomplete="new-password"
          class="block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
      </div>

      <!-- Submit Button -->
      <div>
        <button
          type="submit"
          class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 text-white font-semibold rounded-md shadow"
        >
          {{ __('Register') }}
        </button>
      </div>
    </form>
  </div>


@endsection
