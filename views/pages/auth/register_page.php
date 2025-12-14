@extends('layouts.app_layout')

@section('content')
<div class="md:bg-base-200 min-h-screen pt-20 pb-32 relative">
    <div class="max-w-md mx-auto card bg-base-100 md:shadow-sm rounded-none! md:border md:border-base-300 p-6 ">

        <img src="{{app_url('assets/images/app_logo.png')}}" alt="Food Fusion" class="w-32">
        <a href="<?= app_url("") ?>" class="text-2xl font-semibold mb-2"><?= config('app.name') ?></a>
        <p class="font-semibold mb-2">Create Account</p>

        <form method="POST" action="./register" x-data="{ registering: false }" @submit="registering=true" class="w-full flex flex-col">
            <?= csrf_field() ?>

            <div class="mb-3 w-full">
                <label for="first_name" class="mb-2 block text-sm font-medium">First Name</label>
                <input id="test" type="name" name="first_name" value="<?= session_old_form('first_name') ?>" required autofocus
                    class="input min-w-full" placeholder="Enter your first name">
            </div>

            <div class="mb-3 w-full">
                <label for="last_name" class="mb-2 block text-sm font-medium">Last Name</label>
                <input id="test" type="name" name="last_name" value="<?= session_old_form('last_name') ?>" required autofocus
                    class="input min-w-full" placeholder="Enter your first name">
            </div>

            <div class="mb-3 w-full">
                <label for="email" class="mb-2 block text-sm font-medium">Email</label>
                <input id="email" type="email" name="email" value="<?= session_old_form('email') ?>" required autofocus
                    class="input min-w-full" placeholder="Enter your email">
            </div>


            <div class="mb-3 w-full" x-data="{ show: false }">
                <label for="password" class="mb-2 block text-sm font-medium">Password</label>
                <div class="relative">
                    <input :type="show ? 'text' : 'password'" id="password" name="password" required
                        class="input min-w-full" placeholder="Enter your password" />
                    <span class="absolute top-1/2 right-3 -translate-y-1/2 cursor-pointer z-20" @click="show = !show">
                        <template x-if="!show">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                        </template>
                        <template x-if="show">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="1.5" stroke="currentColor" class="size-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                            </svg>
                        </template>
                    </span>
                </div>
            </div>

            <div class="w-full mb-5 flex justify-between items-center">
                <div>
                    <input class="checkbox checkbox-xs" type="checkbox" id="remember" name="remember">
                    <label class="text-xs" for="remember">Remember Me
                    </label>
                </div>
                <a href="./forgot-password" class="link text-xs">Forgot Password ?</a>
            </div>

            <?php if (session_flash_exist('error')): ?>
                <div class="w-full mt-3 alert alert-error text-xs px-2! py-1.5!">
                    <?= session_flash('error') ?>
                </div>
            <?php endif ?>

            <?php if (session_flash_exist('validation_errors')): ?>
                <div class="w-full mt-3 alert alert-error px-2! py-1.5!">
                    <ul class="m-0 p-0">
                        <?php foreach (session_flash("validation_errors") as $key => $value): ?>
                            <li class="text-xs"><?= ucfirst($key) ?>: <?= $value ?></li>
                        <?php endforeach ?>
                    </ul>
                </div>
            <?php endif ?>


            <button type="submit" class="w-full mt-3 btn btn-primary" :disabled="registering">
                <span x-show="registering" class="loading loading-spinner loading-sm mr-2"></span>
                <span x-show="registering">Registering</span>
                <span x-show="!registering">Register</span>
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