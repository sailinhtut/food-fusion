@extends('layouts.app_layout')

@section('content')
<div class="md:bg-base-200 min-h-screen pt-20 relative">
    <div class="max-w-md mx-auto card bg-base-100 md:shadow-sm rounded-none! md:border md:border-base-300 p-6">
        <img src="{{app_url('assets/images/app_logo.png')}}" alt="Food Fusion" class="w-32">
        <a href="<?= app_url("") ?>" class="text-2xl font-semibold mb-2">{{ config('app.name', 'Food Fusion') }}</a>
        <p class="font-semibold mb-2">Forgot Password</p>

        <form method="POST" action="./forgot-password" x-data="{ submitting: false }" @submit="submitting=true" class="w-full flex flex-col">
            {!! csrf_field() !!}

            <div class="mb-3 w-full">
                <label for="email" class="mb-2 block text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="{{session_old_form('email')}}" required autofocus
                    class="input min-w-full" placeholder="Enter your email">
            </div>


            <?php if (session_flash_exist('error')): ?>
                <div class="w-full mt-3 alert alert-error text-xs px-2! py-1.5!">
                    {{ session_flash('error') }}
                </div>
            <?php endif ?>

            <?php if (session_flash_exist('validation_errors')): ?>
                <div class="w-full mt-3 alert alert-error px-2! py-1.5!">
                    <ul class="m-0 p-0">
                        <?php foreach (session_flash("validation_errors") as $key => $value): ?>
                            <li class="text-xs">{{ ucfirst($key) }}: {{$value}}</li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>


            <button type="submit" class="w-full mt-3 btn btn-primary" :disabled="submitting">
                <span x-show="submitting" class="loading loading-spinner loading-sm mr-2"></span>
                <span x-show="submitting">Submiting</span>
                <span x-show="!submitting">Submit</span>
            </button>
        </form>

        <p class="mt-4 text-center text-sm">
            Already have an account?
            <a href="./login" class="link">Login</a>
        </p>

    </div>

    <button x-data
        class="btn-square absolute top-10 right-10 transition-all duration-300 hover:scale-110"
        @click="$store.theme.toggle()">

        <span x-show="$store.theme.current === 'light'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 ">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
            </svg>
        </span>

        <span x-show="$store.theme.current === 'dark'">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 stroke-amber-500">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
            </svg>
        </span>
    </button>

</div>
@endsection