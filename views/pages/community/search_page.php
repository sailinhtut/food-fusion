@extends('layouts.web_layout')

@section('web_layout_content')
@component('web_navbar')@endcomponent

<div class="min-h-screen pb-32">
    <div class="max-w-6xl mx-auto p-3">

        <div class="flex justify-between items-center mb-3 lg:mt-6">
            <h1 class="text-lg font-semibold">
                Search Results for:
                <span class="opacity-70">"<?= htmlspecialchars($query) ?>"</span>
            </h1>

            <a href="<?= app_url('community/create') ?>" class="btn btn-sm btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
                Create Post
            </a>
        </div>

        <!-- Search bar -->
        <form action="<?= app_url('community/search') ?>" method="get" class="max-w-[300px] flex join-horizontal mb-5">
            <input type="text" name="q" value="<?= htmlspecialchars($query) ?>" class="input input-sm join-item" placeholder="Search Something...">
            <button class="btn btn-sm join-item">
                Search
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </button>
        </form>

        <?php if (!empty($posts)): ?>
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($posts as $post): ?>
                    <a href="<?= app_url('community/' . $post->id) ?>" class="card bg-base-100 border border-base-300 rounded-none! shadow-sm p-4 flex flex-col cursor-pointer group transition-all! duration-100 hover:-translate-y-1.5">

                        <img src="<?= app_url($post->image ?? 'assets/images/app_logo.png') ?>" class="w-full h-48 object-cover rounded mb-4 group-hover:scale-105 group-hover:rounded-none transition-all duration-300" alt="<?= htmlspecialchars($post->title) ?>">

                        <h2 class="font-semibold text-normal"><?= e($post->title) ?></h2>
                        <p class="text-sm text-base-content/70 mb-2 wrap-break-word">
                            <?= htmlspecialchars(substr($post->description, 0, 100)) ?>
                            ...
                        </p>
                        <span class="text-xs text-base-content/50"><?= time_ago($post->created_at) ?></span>


                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-3 py-3 px-5">
                <div class="text-sm text-gray-500">
                    <span class="font-semibold"><?= $pagination->firstItem() ?></span>
                    –
                    <span class="font-semibold"><?= $pagination->lastItem() ?></span>
                    of
                    <span class="font-semibold"><?= $pagination->total() ?></span>
                    results
                </div>

                <div class="join">
                    <?php if ($pagination->onFirstPage()): ?>
                        <button class="join-item btn btn-sm btn-disabled">«</button>
                    <?php else: ?>
                        <a href="<?= $pagination->previousPageUrl() ?>" class="join-item btn btn-sm">«</a>
                    <?php endif; ?>

                    <!-- Page 1 -->
                    <a href="<?= $pagination->url(1) ?>"
                        class="join-item btn btn-sm <?= $pagination->currentPage() === 1 ? 'btn-active' : '' ?>">
                        1
                    </a>

                    <?php
                    $start = max(2, $pagination->currentPage() - 1);
                    $end   = min($pagination->lastPage() - 1, $pagination->currentPage() + 1);
                    ?>

                    <?php for ($i = $start; $i <= $end; $i++): ?>
                        <a href="<?= $pagination->url($i) ?>"
                            class="join-item btn btn-sm <?= $pagination->currentPage() === $i ? 'btn-active' : '' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>

                    <?php if ($pagination->lastPage() > 1): ?>
                        <a href="<?= $pagination->url($pagination->lastPage()) ?>"
                            class="join-item btn btn-sm <?= $pagination->currentPage() === $pagination->lastPage() ? 'btn-active' : '' ?>">
                            <?= $pagination->lastPage() ?>
                        </a>
                    <?php endif; ?>

                    <?php if ($pagination->hasMorePages()): ?>
                        <a href="<?= $pagination->nextPageUrl() ?>" class="join-item btn btn-sm">»</a>
                    <?php else: ?>
                        <button class="join-item btn btn-sm btn-disabled">»</button>
                    <?php endif; ?>
                </div>
            </div>

        <?php else: ?>
            <p class="text-center text-base-content/70 mt-6">
                No results for "<strong><?= htmlspecialchars($query) ?></strong>".
            </p>
            <div class="mt-6 flex items-center justify-center gap-3">
                <a href="<?= app_url('community') ?>" class="btn btn-primary btn-sm">
                    Go Community
                </a>

                <button class="btn btn-outline btn-sm" onclick="window.history.back()">
                    Go Back
                </button>
            </div>
        <?php endif; ?>

    </div>
</div>

@component('web_footer')@endcomponent

@endsection