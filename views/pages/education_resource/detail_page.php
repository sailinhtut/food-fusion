@extends('layouts.web_layout')

@section('meta_data')
<!-- Page Title & Meta -->
<title><?= $resource->title ?> | <?= config('app.name') ?></title>
<meta name="description" content="<?= $resource->description ?>">
<meta name="keywords" content="<?= implode(',', $resource->tags ?? []) ?>">
<meta name="author" content="<?= config('app.name') ?>">
<meta name="robots" content="index, follow">

<!-- Open Graph (Facebook / LinkedIn) -->
<meta property="og:title" content="<?= $resource->title ?>" />
<meta property="og:description" content="<?= $resource->description ?>" />
<meta property="og:type" content="product" />
<meta property="og:url" content="<?= app_url('education_resources/' . $resource->id) ?>" />
<meta property="og:image" content="<?= app_url($resource->image ?? 'assets/images/app_logo.png') ?>" />
<meta property="og:site_name" content="<?= config('app.name') ?>" />

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?= $resource->title ?>">
<meta name="twitter:description" content="<?= $resource->description ?>">
<meta name="twitter:image" content="<?= app_url($resource->image ?? 'assets/images/app_logo.png') ?>">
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
            <?php if ($resource->image): ?>
                <div class="relative w-full h-72 mb-4 overflow-hidden border border-base-300">
                    <img
                        src="<?= app_url($resource->image) ?>"
                        alt="<?= $resource->title ?>"
                        class="absolute inset-0 w-full h-72 object-fill blur-sm ">
                    <img
                        src="<?= app_url($resource->image) ?>"
                        alt="<?= $resource->title ?>"
                        class="relative z-10 w-full h-72 object-contain rounded-xl">
                </div>
            <?php endif; ?>

            <h1 class="text-2xl font-semibold mb-2"><?= $resource->title ?></h1>

            <?php if ($resource->tags) : ?>
                <div class="flex gap-2 mb-2">
                    <?php foreach ($resource->tags as $tag): ?>
                        <div class="badge badge-sm bg-secondary rounded-sm! text-secondary-content"><?= e(ucwords(strtolower($tag))) ?></div>
                    <?php endforeach ?>
                </div>
            <?php endif ?>

            <?php if ($resource->read_time) : ?>
                <p class="text-normal text-sm">Read: <?= e($resource->read_time ?? '') ?>
                </p>
            <?php endif ?>

            <div class="mt-5 prose text-justify! w-full overflow-scroll text-sm">
                <?= $resource->content ?>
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

            <?php if ($resource->file): ?>
                <a class="btn btn-primary rounded-full! w-fit mt-5" href="<?= app_url($resource->file ?? 'assets/images/app_logo.png') ?>"
                    target="_blank">Download Resource</a>
            <?php endif; ?>

            <p class="mt-5 text-sm ">Date: <?= format_datetime($resource->created_at) ?>
            </p>


            <?php if ($resource->user_id === auth()->id()): ?>
                <div class="flex gap-2 mt-5">
                    <a href="<?= app_url('recipes/') . $resource->id ?>/edit" class="btn btn-sm">Edit Post</a>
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

                            <form action="<?= app_url('recipes/') . $resource->id ?>/delete" method="GET">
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