@extends('layouts.web_layout')
@section('meta_data')
<!-- Page Title & Meta -->
<title><?= $recipe->title ?> | <?= config('app.name') ?></title>
<meta name="description" content="<?= $recipe->description ?>">
<meta name="keywords" content="<?= implode(',', $recipe->tags ?? []) ?>">
<meta name="author" content="<?= config('app.name') ?>">
<meta name="robots" content="index, follow">

<!-- Open Graph (Facebook / LinkedIn) -->
<meta property="og:title" content="<?= $recipe->title ?>" />
<meta property="og:description" content="<?= $recipe->description ?>" />
<meta property="og:type" content="product" />
<meta property="og:url" content="<?= app_url('recipes/' . $recipe->id) ?>" />
<meta property="og:image" content="<?= app_url($recipe->image ?? 'assets/images/app_logo.png') ?>" />
<meta property="og:site_name" content="<?= config('app.name') ?>" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $recipe->title ?>">
<meta name="twitter:description" content="<?= $recipe->description ?>">
<meta name="twitter:image" content="<?= app_url($recipe->image ?? 'assets/images/app_logo.png') ?>">
@endsection

@section('web_layout_content')
@component('web_navbar')@endcomponent
<div class="lg:bg-base-200 min-h-screen pb-32">
    <div class="max-w-5xl mx-auto">
        <div class="p-3 lg:px-0">
            <button onclick="history.back()" class="btn btn-sm bg-base-100 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                </svg>
                Back
            </button>
        </div>

        <div class="w-full card bg-base-100 lg:shadow-sm p-3 lg:p-6">
            <?php if ($recipe->image): ?>
                <div class="relative w-full h-72 mb-4 overflow-hidden border border-base-300">

                    <!-- Blurred Glassmorphism Background -->

                    <img
                        src="<?= app_url($recipe->image) ?>"
                        alt="<?= $recipe->title ?>"
                        class="absolute inset-0 w-full h-72 object-fill blur-sm ">
                    <img
                        src="<?= app_url($recipe->image) ?>"
                        alt="<?= $recipe->title ?>"
                        class="relative z-10 w-full h-72 object-contain rounded-xl">
                </div>
            <?php endif; ?>


            <h1 class="text-2xl font-semibold mb-2"><?= $recipe->title ?></h1>

            <?php if ($recipe->preparation_time) : ?>
                <p class="text-normal ">Preparation Time: <?= e($recipe->preparation_time ?? '') ?>
                </p>
            <?php endif ?>
            <?php if ($recipe->cook_time) : ?>
                <p class="text-normal ">Cook Time: <?= e($recipe->cook_time ?? '') ?>
                </p>
            <?php endif ?>
            <p class="text-normal ">Cuisine: <?= e($recipe->category()?->name ?? 'Unknown') ?>
            </p>
            <p class="text-normal ">Dietary: <?= e($recipe->dietary_preferences ? implode(',', $recipe->dietary_preferences) : 'Unknown') ?>
            </p>


            <div class="mt-5 prose !text-justify w-full overflow-scroll text-sm">
                <?= $recipe->content ?>
            </div>

            <p class='font-semibold mt-4'>Share via</p>
            <div class="flex gap-3 mt-2">
                <a href="<?= $socialShareLinks['facebook'] ?>" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/facebook_svg.svg') ?>" alt="Facebook"
                        class="size-5">
                </a>

                <a href="<?= $socialShareLinks['twitter'] ?>" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/x_svg.svg') ?>" alt="Twitter" class="size-5">
                </a>

                <a href="<?= $socialShareLinks['linkedin'] ?>" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/linkedin_svg.svg') ?>" alt="LinkedIn"
                        class="size-5">
                </a>

                <a href="<?= $socialShareLinks['whatsapp'] ?>" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/whatsapp_svg.svg') ?>" alt="WhatsApp"
                        class="size-5">
                </a>

                <a href="<?= $socialShareLinks['telegram'] ?>" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/telegram_svg.svg') ?>" alt="Telegram"
                        class="size-5">
                </a>
            </div>

            <p class="mt-5 text-sm ">Date: <?= format_datetime($recipe->created_at) ?>
            </p>
            <p class="text-sm flex items-center gap-2">View: <?= format_number_short($recipe->views ?? 0) ?>

                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3 inline">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>

            </p>





            <?php if ($recipe->user_id === auth()->id()): ?>
                <div class="flex gap-2 mt-5">
                    <a href="<?= app_url('recipes/') . $recipe->id ?>/edit" class="btn btn-sm">Edit Post</a>
                    <button class="btn btn-sm btn-outline btn-error" onclick="delete_account_modal.showModal()">Delete Post</button>
                </div>

                <dialog class="modal" id="delete_account_modal">
                    <div class="modal-box border border-base-300 rounded-md">
                        <form method="dialog">
                            <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                        </form>

                        <h3 class="font-semibold text-lg mb-2">Confirm Deletion</h3>
                        <p class="text-sm mb-3">Are you sure you want to delete ?</p>

                        <div class="modal-action mt-0">
                            <form method="dialog">
                                <button class="btn">Cancel</button>
                            </form>

                            <form action="<?= app_url('recipes/') . $recipe->id ?>/delete" method="GET">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-error">Delete</button>
                            </form>
                        </div>
                    </div>
                </dialog>
            <?php endif; ?>



        </div>
    </div>


</div>

@component('web_footer')@endcomponent
@endsection