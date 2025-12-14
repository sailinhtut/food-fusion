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
        <h1 class="text-6xl font-bold text-error mb-3">500</h1>
        <p class="text-xl font-semibold mb-2">Internal Server Error</p>
        <p class="text-gray-500 mb-2">
            Something went wrong on our end.
            Please try again later.
        </p>
        <p class="text-gray-400 text-sm italic">
            {{ $message ?? "" }} 
        </p>

        <!-- Action Buttons -->
        <div class="mt-6 flex items-center justify-center gap-3">
            <a href="{{app_url()}}" class="btn btn-error btn-sm">
                Go Home
            </a>

            <button class="btn btn-outline btn-sm" onclick="window.location.reload()">
                Retry
            </button>
        </div>
    </div>
</div>
@endsection