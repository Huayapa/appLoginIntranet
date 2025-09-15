@extends('layouts.app')

@section('content')
<div class="min-h-[20rem] flex items-center justify-center bg-gray-50 px-4">
  <div class="max-w-lg w-full bg-white rounded-lg shadow-md p-6">
    <div class="border-b border-gray-200 pb-4 mb-6">
      <h1 class="text-2xl font-semibold text-gray-800">{{ __('Dashboard') }}</h1>
    </div>

    @if (session('status'))
        <div
        role="alert"
        class="mb-6 rounded-lg bg-green-50 border border-green-400 p-4 text-green-700 flex items-center space-x-3"
        >
        <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
        <p class="text-sm font-medium">{{ session('status') }}</p>
        </div>
    @endif

    <div class="flex items-center text-green-600 text-lg font-semibold space-x-2">
  <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
  </svg>
  <span>{{ __('You are logged in!') }}</span>
</div>
  </div>
</div>
@endsection
