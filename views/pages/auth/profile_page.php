@extends('layouts.web_layout')

@section('web_layout_content')
@component('web_navbar')@endcomponent
<div class="md:bg-base-200 min-h-screen lg:pt-10 pb-20 relative">
    <div class="max-w-3xl mx-auto card bg-base-100 md:shadow-sm rounded-none! md:border md:border-base-300 p-3 lg:p-6">
        <div class="mb-5">
            <p class="lg:text-lg font-semibold">Your Profile</p>
            <p class="text-sm text-slate-500">Manage your personal information and account settings.</p>
        </div>

        <div class="border border-base-300 p-4" x-data="{ preview:  '<?= auth()->user()->profile ?? app_url('assets/images/blank_profile.png')  ?>' }">


            <div class="flex items-start gap-5">

                <div class="avatar">
                    <div class="w-28 rounded-full border border-slate-300">
                        <img :src="preview" class="object-cover object-center" />
                    </div>
                </div>

                <div class="flex flex-col gap-2">
                    <p class="font-medium text-base">Welcome, <?= auth()->user()->first_name  ?></p>

                    <div class="flex flex-col gap-2">
                        <form action="<?= app_url('profile/' . auth()->id()) ?>" method="POST"
                            enctype="multipart/form-data" x-data>
                            <?= csrf_field() ?>

                            <button type="button" class="btn btn-xs w-fit" @click="$refs.profileInput.click()">
                                Choose & Update Photo
                            </button>

                            <input type="file" name="profile" class="hidden" accept="image/*" x-ref="profileInput"
                                @change="$el.form.submit()">
                        </form>


                        <form action="<?= app_url('profile/' . auth()->id()) ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="remove_profile" value="1">
                            <button class="btn btn-xs w-fit">Remove Photo</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <div class="border border-base-300 p-4 mt-6">
            <h2 class="font-semibold mb-4">Personal Information</h2>

            <form action="<?= app_url('profile/' . auth()->id()) ?>" method="POST" class="grid gap-4">
                <?= csrf_field() ?>

                <input type="text" name="first_name" class="input input-bordered input-sm" placeholder="First Name"
                    value="<?= e(auth()->user()->first_name) ?>">

                <input type="text" name="last_name" class="input input-bordered input-sm" placeholder="Last Name"
                    value="<?= e(auth()->user()->last_name) ?>">

                <input type="text" name="email" class="input input-bordered input-sm" placeholder="Email"
                    value="<?= e(auth()->user()->email) ?>" readonly>

                <button class="btn btn-primary btn-sm w-fit">Save Changes</button>
            </form>
        </div>

        <!-- <div class="border border-base-300 p-4 mt-6">
            <h2 class="font-semibold">Email Verification</h2>
            <?php if (auth()->user()->email_verified_at): ?>
                <p class="text-success mt-2 text-sm">Your email is verified ✔</p>
            <?php else: ?>
                <p class="mt-2 text-sm text-error">Your email is not verified.</p>
                <form method="POST" action="/">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary btn-sm w-fit mt-3">Send Verification Email</button>
                </form>
            <?php endif ?>
        </div> -->

        <div class="border border-base-300  p-4 mt-6">
            <h2 class="font-semibold">Reset Password</h2>
            <p class="text-sm mt-1">Forgot your password? Receive a reset link.</p>

            <form method="POST" action="/" class="mt-3">
                <?= csrf_field() ?>
                <input type="hidden" name="email" value="{{ auth()->user()->email }}">
                <button type="submit" class="btn btn-primary btn-sm w-fit">Send Reset Link</button>
                <a type="button" href="<?= app_url('forgot-password') ?>" class="btn btn-primary btn-sm w-fit">Forgot Password</a>
            </form>
        </div>

        {{-- Delete Account --}}
        <div class="border border-base-300 p-4 mt-6">
            <h2 class="font-semibold text-error">Delete Account</h2>
            <p class="text-sm mt-2 mb-4">
                Deleting your account is permanent and cannot be undone.
            </p>

            <button onclick="delete_account_modal.showModal()" class="btn btn-error btn-outline btn-sm w-fit">
                Delete Account
            </button>

            <dialog class="modal" id="delete_account_modal">
                <div class="modal-box border border-base-300 rounded-md">
                    <form method="dialog">
                        <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                    </form>

                    <h3 class="font-semibold text-lg mb-2">Confirm Deletion</h3>
                    <p class="text-sm mb-3">Are you sure you want to delete your account?</p>

                    <div class="modal-action mt-0">
                        <form method="dialog">
                            <button class="btn">Cancel</button>
                        </form>

                        <form action="<?= app_url('profile/' . auth()->id() . '/delete') ?>" method="POST">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-error">Delete</button>
                        </form>
                    </div>
                </div>
            </dialog>
        </div>

    </div>

</div>

@component('web_footer')@endcomponent

@endsection