@extends('layouts.app')

@section('content')
  <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
    <h2 class="text-2xl font-bold text-center mb-6">{{ __('Login') }}</h2>

    <form method="POST" action="{{ route('login') }}" class="space-y-6" novalidate>
      @csrf

      <!-- Email -->
      <div>
        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">{{ __('Email Address') }}</label>
        <input
          id="email"
          type="email"
          name="email"
          value="{{ old('email') }}"
          required
          autocomplete="email"
          autofocus
          class="appearance-none block w-full px-3 py-2 border @error('email') border-red-500 @else border-gray-300 @enderror rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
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
          type="password"
          name="password"
          required
          autocomplete="current-password"
          class="appearance-none block w-full px-3 py-2 border @error('password') border-red-500 @else border-gray-300 @enderror rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        />
        @error('password')
          <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
      </div>

      <!-- Remember Me -->
      <div class="flex items-center">
        <input
          id="remember"
          name="remember"
          type="checkbox"
          {{ old('remember') ? 'checked' : '' }}
          class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
        />
        <label for="remember" class="ml-2 block text-sm text-gray-900 cursor-pointer">
          {{ __('Remember Me') }}
        </label>
      </div>

      <!-- Buttons -->
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <button
          type="submit"
          class="w-full sm:w-auto inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500"
        >
          {{ __('Login') }}
        </button>

        @if (Route::has('password.request'))
          <a
            href="{{ route('password.request') }}"
            class="mt-3 sm:mt-0 text-sm text-blue-600 hover:text-blue-800 focus:outline-none focus:underline"
          >
            {{ __('Forgot Your Password?') }}
          </a>
        @endif
      </div>
    </form>
    <div class="flex flex-col space-x-4 justify-center mt-8 gap-1 w-full">
    <!-- Botón Google -->
    <a href="{{ route('logingoogle') }}" 
       class="flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md shadow">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
            <!-- Icono Google SVG simple -->
            <path d="M21.805 10.023H12v3.954h5.09c-.218 1.188-1.374 3.484-5.09 3.484-3.06 0-5.55-2.54-5.55-5.67s2.49-5.67 5.55-5.67c1.742 0 2.91.742 3.586 1.38l2.44-2.34C16.69 5.175 14.56 4.2 12 4.2 6.47 4.2 2 8.676 2 14.3s4.47 10.1 10 10.1c5.765 0 9.574-4.04 9.574-9.726 0-.656-.075-1.15-.16-1.65z"/>
        </svg>  
        Iniciar sesión con Google
    </a>

    <!-- Botón GitHub -->
    <a href="{{ route('logingithub') }}" 
       class="flex items-center px-4 py-2 bg-gray-800 m-0 hover:bg-gray-900 text-white rounded-md shadow">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 24 24">
            <!-- Icono GitHub SVG simple -->
            <path fill-rule="evenodd" clip-rule="evenodd" d="M12 .297a12 12 0 00-3.793 23.4c.6.11.82-.26.82-.577 0-.285-.01-1.04-.015-2.04-3.338.724-4.042-1.61-4.042-1.61-.546-1.386-1.333-1.756-1.333-1.756-1.09-.745.082-.73.082-.73 1.205.085 1.84 1.237 1.84 1.237 1.07 1.834 2.807 1.304 3.492.996.107-.776.42-1.305.763-1.606-2.665-.3-5.466-1.334-5.466-5.93 0-1.31.467-2.38 1.235-3.22-.123-.302-.535-1.516.117-3.16 0 0 1.008-.322 3.3 1.23a11.49 11.49 0 016 0c2.29-1.552 3.296-1.23 3.296-1.23.654 1.644.242 2.858.12 3.16.77.84 1.233 1.91 1.233 3.22 0 4.61-2.807 5.625-5.48 5.92.43.372.81 1.102.81 2.222 0 1.606-.015 2.896-.015 3.286 0 .32.21.695.825.577A12.002 12.002 0 0012 .297z"/>
        </svg>
        Iniciar sesión con GitHub
    </a>
</div>
  </div>

@endsection
