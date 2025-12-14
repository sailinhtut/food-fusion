@extends('layouts.web_layout')

@section('web_layout_content')

@component('web_navbar')@endcomponent

<div class="p-3 lg:p-7 max-w-4xl mx-auto min-h-screen">
    <p class="text-xl md:text-2xl font-semibold mb-4">Popluate Dummy Data</p>
    <p class="mb-3">
        Click below button to add some dummpy data into current database.
    </p>
    <div x-data="{ submitting: false, message: '' }" class="">
        <form
            action="<?= app_url('populate-dummpy-data') ?>"
            method="POST"
            @submit.prevent="submitting = true; message=''; $el.submit()"
            class="space-y-4">
            <?= csrf_field() ?>

            <button
                type="submit"
                class="btn btn-primary flex items-center justify-center"
                :disabled="submitting">
                <span x-show="!submitting">Populate</span>
                <svg x-show="submitting" class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
            </button>
        </form>
    </div>

</div>

@component('web_footer')@endcomponent

@endsection