@extends('layouts.app_layout')

@section('content')
<div class="min-h-[70vh] flex flex-col items-center justify-center text-center px-6">

    <!-- App Logo -->
    <div class="flex flex-col items-center mb-6">
        <img src="{{app_url('assets/images/app_logo.png')}}"
            alt="{{config('app.name', 'Food Fusion')}}"
            class="w-28 opacity-90">
        <p class="text-2xl font-semibold mt-2">
            {{config("app.name", "Food Fusion")}}
        </p>
    </div>

    <!-- Error Section -->
    <div class="max-w-lg"
        x-data="{ t: {{ $seconds ?? 0 }} }"
        x-init="setInterval(() => t > 0 ? t-- : location.reload(), 1000)">

        <h1 class="text-6xl font-bold text-error mb-3">429</h1>
        <p class="text-xl font-semibold mb-2">Too Many Requests</p>

        <p class="text-gray-500 mb-2">
            You have made too many requests in a short period of time.
            Please wait before trying again.
        </p>

        <p class="text-gray-400 text-sm italic">
            Try again in
            <span class="font-semibold"
                x-text="Math.floor(t/60) + ':' + String(t%60).padStart(2,'0')">
            </span>
        </p>

        <!-- Action Buttons -->
        <div class="mt-6 flex items-center justify-center gap-3">
            <button class="btn btn-error btn-sm" disabled>
                Please Wait
            </button>

            <a href="{{app_url()}}" class="btn btn-outline btn-sm">
                Go Home
            </a>
        </div>
    </div>

</div>
@endsection