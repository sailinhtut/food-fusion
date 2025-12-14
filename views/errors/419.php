@extends('layouts.app_layout')

@section('content')
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-6">

    <!-- App Logo -->
    <div class="flex flex-col items-center mb-6">
        <img src="{{app_url('assets/images/app_logo.png')}}"
            alt="{{config('app.name', 'Food Fusion')}}"
            class="w-28 opacity-90">
        <p class="text-2xl font-semibold mt-2">{{config("app.name", "Food Fusion")}}</p>
    </div>

    <!-- Error Section -->
    <div class="max-w-lg">
        <h1 class="text-6xl font-bold text-warning mb-3">419</h1>
        <p class="text-xl font-semibold mb-2">Page Expired</p>
        <p class="text-gray-500 mb-2">
            CSRF token mismatch.
            Please refresh the page and try again.
        </p>
        <p class="text-gray-400 text-sm italic">
            {{ $message ?? "" }}
        </p>

        <!-- Action Buttons -->
        <div class="mt-6 flex items-center justify-center gap-3">
            <button class="btn btn-warning btn-sm" onclick="window.location.reload()">
                Refresh Page
            </button>

            <a href="{{app_url()}}" class="btn btn-outline btn-sm">
                Go Home
            </a>
        </div>
    </div>
</div>
@endsection