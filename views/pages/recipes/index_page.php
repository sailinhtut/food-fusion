@extends('layouts.web_layout')

@section('web_layout_content')
@component('web_navbar')@endcomponent
<div class="min-h-screen pb-32">
    <div class="max-w-6xl mx-auto p-3">

        <div class="flex justify-between items-center mb-3 lg:mt-6">
            <h1 class="text-lg font-semibold">Recipes</h1>
            <!-- <a href="<?= app_url('recipes/create') ?>" class="btn btn-sm btn-primary">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                </svg>
                Create Recipe</a> -->
        </div>

        <form action="<?= app_url('recipes/search') ?>" class="max-w-[300px] flex join-horizontal mb-5">
            <input type="text" name="q" id="q" class="input input-sm join-item" placeholder="Search Something...">
            <button class="btn btn-sm join-item">
                Search <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </button>
        </form>

        <?php if (!empty($recipes)): ?>
            <div class="grid md:grid-cols-3 lg:grid-cols-4 gap-6">
                <?php foreach ($recipes as $recipe): ?>
                    <a href="<?= app_url('recipes/' . $recipe->id) ?>" class="card bg-base-100 border border-base-300 rounded-none! shadow-sm p-4 flex flex-col cursor-pointer group transition-all! duration-100 hover:-translate-y-1.5">

                        <img src="<?= app_url($recipe->image ?? 'assets/images/app_logo.png') ?>" class="w-full h-48 object-cover rounded mb-4 group-hover:scale-105 group-hover:rounded-none transition-all duration-300" alt="<?= htmlspecialchars($recipe->title) ?>">

                        <h2 class="font-semibold text-normal"><?= e($recipe->title) ?></h2>
                        <!-- <p class="text-sm text-base-content/70 mb-2 wrap-break-word">
                            <?= htmlspecialchars(substr($recipe->description, 0, 100)) ?>
                            ...
                        </p> -->
                        <p class="mt-1 text-xs text-base-content/50">
                            <?= $recipe->preparation_time ? 'Preparation ' . e($recipe->preparation_time) . ' • ' : '' ?><?= $recipe->cook_time ? 'Cook ' . e($recipe->cook_time) : '' ?><?= $recipe->cooking_difficulty ? ' • ' . e(ucfirst($recipe->cooking_difficulty)) : '' ?>
                        </p>
                        <?php if ($recipe->category()): ?>
                            <span class="text-xs text-base-content/50">Cuisine: <?= e($recipe->category()?->name ?? 'Unknown') ?></span>
                        <?php endif ?>
                        <?php if ($recipe->dietary_preferences): ?>
                            <span class="text-xs text-base-content/50">Dietary: <?= e($recipe->dietary_preferences ? implode(',', $recipe->dietary_preferences) : 'Unknown') ?></span>
                        <?php endif ?>

                    </a>
                <?php endforeach; ?>
            </div>

            <!-- Pagination -->
            <!-- <div class="flex justify-center mt-8 space-x-2">
                <?php
                $totalPages = ceil($pagination->total / $perPage);
                for ($i = 1; $i <= $totalPages; $i++):
                    $active = $i == $page ? 'btn-primary' : 'btn-outline';
                ?>
                    <a href="<?= app_url('recipes?page=' . $i) ?>" class="btn btn-sm <?= $active ?>"><?= $i ?></a>
                <?php endfor; ?>
            </div> -->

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
            <p class="text-center text-base-content/70 mt-6">No recipes found. </p>
        <?php endif; ?>

    </div>
</div>

@component('web_footer')@endcomponent

@endsection