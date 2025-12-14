@extends('layouts.admin_layout')

@section('admin_dashboard_content')

<div class="p-5 min-h-screen ">
    <p class="lg:text-lg font-semibold">Community Posts</p>

    <div class="mt-3 flex xl:flex-row flex-col justify-between gap-2">
        <div class="flex flex-row gap-2 flex-wrap" x-data>
            <div class="join join-horizontal">
                <select class="select select-sm join-item" x-model="$store.bulk.current_action">
                    <option value="">Bulk Actions</option>
                    <option value="bulk_delete_selected">Delete Selected</option>
                    <option value="bulk_delete_all">Delete All</option>
                </select>
                <button class="join-item btn btn-sm" @click="$store.bulk.commit()">Commit</button>
            </div>
            <button class="btn btn-sm shadow-none" onclick="create_post_modal.showModal()">Add Post</button>
        </div>

        <dialog id="bulk_delete_selected" class="modal" x-data="{ loading: false }">
            <div class="modal-box relative">
                <form method="dialog">
                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                </form>

                <p class="text-lg font-semibold py-0">Confirm Delete</p>
                <p class="py-2 mb-0 text-sm">
                    Are you sure you want to delete
                    <span class="italic text-error">Selected Posts</span>?
                </p>

                <template x-if="$store.bulk.hasCandidates">
                    <ul class="text-sm pl-10 list-decimal max-h-24 overflow-y-auto bg-base-200 p-3">
                        <template x-for="id in $store.bulk.candidates" :key="id">
                            <li x-text="'Post ID: ' + id"></li>
                        </template>
                    </ul>
                </template>

                <div class="mt-3 modal-action">
                    <form method="dialog"><button class="btn" :disabled="loading">Cancel</button></form>

                    <form method="POST" action="<?= app_url('admin/dashboard/community/bulk/delete-selected') ?>"
                        @submit="loading = true">
                        <?= csrf_field() ?>
                        <template x-for="id in $store.bulk.candidates" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <button type="submit" class="btn btn-error flex items-center gap-2" :disabled="loading">
                            <span x-show="!loading">Delete Candidates</span>
                            <span x-show="loading" class="loading loading-spinner loading-xs"></span>
                            <span x-show="loading">Deleting...</span>
                        </button>
                    </form>
                </div>
            </div>
        </dialog>

        <dialog id="bulk_delete_all" class="modal" x-data="{ loading: false }">
            <div class="modal-box relative">
                <form method="dialog">
                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                </form>

                <p class="text-lg font-semibold">Confirm Delete</p>
                <p class="text-sm mb-4">
                    Are you sure you want to delete
                    <span class="text-error">All Posts</span>?
                </p>

                <div class="modal-action">
                    <form method="dialog"><button class="btn" :disabled="loading">Cancel</button></form>

                    <form method="POST" action="<?= app_url('admin/dashboard/community/bulk/delete-all') ?>"
                        @submit="loading = true">
                        <?= csrf_field() ?>
                        <template x-for="id in $store.bulk.candidates" :key="id">
                            <input type="hidden" name="ids[]" :value="id">
                        </template>
                        <button type="submit" class="btn btn-error flex items-center gap-2" :disabled="loading">
                            <span x-show="!loading">Delete</span>
                            <span x-show="loading" class="loading loading-spinner loading-xs"></span>
                            <span x-show="loading">Deleting...</span>
                        </button>
                    </form>
                </div>
            </div>
        </dialog>

        <div class="flex flex-row flex-wrap justify-start xl:justify-end gap-2">
            <!-- product search bar -->
            <form id="queryForm" method="GET" action="" class="join join-horizontal">
                <input type="text" class="join-item input input-sm rounded-l-box" name="query">
                <button class="join-item btn btn-sm">Search</button>
            </form>
        </div>
    </div>

    <div class="mt-3 card overflow-x-auto shadow-sm border border-base-300">
        <div class="card-body p-0! m-0">
            <table class="table">
                <thead>
                    <tr>
                        <th class="w-[10px]">
                            <input type="checkbox" class="checkbox checkbox-xs rounded-sm!" x-data
                                :checked="$store.bulk.isAllSelected()"
                                @change="$store.bulk.toggleSelectAll($el.checked)">
                        </th>
                        <th class="w-[50px]">No.</th>
                        <th class="w-[50px]">Image</th>
                        <th class="w-[150px]">Name</th>
                        <th class="w-[180px]">Description</th>
                        <th class="w-[150px]">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($posts as  $i =>  $post): ?>
                        <tr>
                            <td>
                                <input type="checkbox" class="checkbox checkbox-xs rounded-sm! row-checkbox"
                                    data-id="<?= $post->id ?>" x-data
                                    :checked="$store.bulk.candidates.includes(<?= $post->id ?>)"
                                    @change="$store.bulk.toggleCandidate(<?= $post->id ?>)">
                            </td>
                            <td><?= (($page - 1) * $perPage) + ($i + 1) ?>.</td>
                            <td>
                                <div class="avatar">
                                    <div
                                        class="w-5 rounded-sm ring ring-base-300 ring-offset-base-100 ring-offset-2">
                                        <img src="<?= app_url($post->image ?? 'assets/images/app_logo.png') ?>"
                                            alt="Image" />
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div onclick="document.getElementById('detail_modal_<?= $post->id ?>').showModal()"
                                    class="cursor-default hover:underline"><?= $post->title ?></div>
                            </td>

                            <td><?= substr($post->description, 0, 50) ?></td>

                            <td>
                                <div tabindex="0" role="button" class="dropdown dropdown-left">
                                    <div class="btn btn-square btn-sm btn-ghost">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 12.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5ZM12 18.75a.75.75 0 1 1 0-1.5.75.75 0 0 1 0 1.5Z" />
                                        </svg>
                                    </div>
                                    <ul tabindex="0"
                                        class="menu dropdown-content bg-base-100 border border-base-300 w-30 rounded-box p-1 shadow-sm min-w-[150px]">
                                        <li>
                                            <button
                                                onclick="document.getElementById('detail_modal_<?= $post->id ?>').showModal()">
                                                View Details
                                            </button>
                                        </li>
                                        <li><button
                                                onclick="document.getElementById('edit_modal_<?= $post->id ?>').showModal()">Edit</button>
                                        </li>
                                        <li>
                                            <button type="button" class="text-error"
                                                onclick="document.getElementById('delete_modal_<?= $post->id  ?>').showModal()">
                                                Delete
                                            </button>
                                        </li>
                                    </ul>
                                </div>

                                <!-- post detail modal -->
                                <dialog id="detail_modal_<?= $post->id ?>" class="modal">
                                    <div class="modal-box max-w-2xl max-h-[85vh]! overflow-y-auto">
                                        <form method="dialog">
                                            <button
                                                class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                        </form>

                                        <h3 class="text-lg font-semibold text-center mb-3">
                                            Post Details
                                        </h3>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <?php if ($post->image): ?>
                                                <div class="flex items-start justify-start mb-4 col-span-2">
                                                    <div
                                                        class="w-42 rounded-sm">
                                                        <img src="<?= app_url($post->image ?? 'assets/images/app_logo.png') ?>"
                                                            alt="Image" />
                                                    </div>
                                                </div>
                                            <?php endif ?>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">Post ID</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $post->id ?>" readonly>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">User ID</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $post->user_id ?>" readonly>
                                            </div>
                                            <div class="flex flex-col gap-1 col-span-2">
                                                <label class="text-sm">Title</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $post->title ?>" readonly>
                                            </div>

                                            <div class="flex flex-col gap-1 col-span-2"">
                                                <label class=" text-sm">Description</label>
                                                <textarea id="description" name="description" rows="3" required class="textarea min-w-full resize-y!" placeholder="Post description" readonly><?= $post->description ?></textarea>
                                            </div>
                                            <div class="flex flex-col gap-1 col-span-2"">
                                                <label class=" text-sm">Content</label>
                                                <textarea id="content" name="content" rows="3" required class="textarea min-w-full resize-y!" placeholder="Post content" readonly><?= $post->content ?></textarea>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">Created At</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $post->created_at ? format_datetime($post->created_at) : '' ?>"
                                                    readonly>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class=" text-sm">Updated At</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $post->updated_at ? format_datetime($post->updated_at) : '' ?>"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="modal-action mt-6">
                                            <form method="dialog">
                                                <button class="btn btn-primary w-full">Close</button>
                                            </form>
                                        </div>
                                </dialog>

                                <!-- post edit modal -->
                                <dialog id="edit_modal_<?= $post->id ?>" class="modal">
                                    <div class="modal-box max-w-2xl max-h-[85vh]! overflow-y-auto">
                                        <form method="dialog">
                                            <button
                                                class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                        </form>

                                        <h3 class="text-lg font-semibold text-center mb-3">Edit Post</h3>

                                        <form
                                            method="POST"
                                            enctype="multipart/form-data"
                                            action="<?= app_url('admin/dashboard/community/' . $post->id . '/update') ?>">
                                            <?= csrf_field() ?>

                                            <div class="mb-3 w-full">
                                                <label for="image" class="mb-2 block text-sm">Image</label>
                                                <input type="file" id="image" name="image" value="<?= session_old_form('image',  isset($post) ? $post->image : null) ?>" class="file-input min-w-full" placeholder="Optional image path">
                                            </div>

                                            <?php if (isset($post)): ?>
                                                <?php if ($post->image): ?>
                                                    <img src="<?= app_url($post->image) ?>" class="w-full h-40 object-cover rounded mb-3" alt="<?= $post->title ?>">
                                                <?php endif; ?>

                                                <div class="w-full mb-5 flex justify-between items-center">
                                                    <div>
                                                        <input class="checkbox checkbox-xs" type="checkbox" id="remove_image" name="remove_image">
                                                        <label class="text-xs" for="remove_image">Remove Image
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endif ?>

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                <div class="flex flex-col gap-1 col-span-2">
                                                    <label class="text-sm">User ID</label>
                                                    <input name="user_id" class="input min-w-full border-base-300"
                                                        value="<?= $post->user_id ?>" required>
                                                </div>

                                                <div class="flex flex-col gap-1 col-span-2">
                                                    <label class="text-sm">Title</label>
                                                    <input name="title" class="input min-w-full border-base-300"
                                                        value="<?= $post->title ?>" required>
                                                </div>

                                                <div class="flex flex-col gap-1 col-span-2"">
                                                    <label class=" text-sm">Description</label>
                                                    <textarea id="description" name="description" rows="3" class="textarea min-w-full resize-y!" placeholder="Post description"><?= session_old_form('description', $post->description) ?></textarea>
                                                </div>

                                                <div class="flex flex-col gap-1 col-span-2"">
                                                    <label class=" text-sm">Content</label>
                                                    <textarea id="content" name="content" rows="3" class="textarea min-w-full resize-y!" placeholder="Post content"><?= session_old_form('content', $post->content) ?></textarea>
                                                </div>

                                            </div>

                                            <div class="modal-action mt-3">
                                                <button type="submit" class="btn btn-primary">Update Post</button>
                                            </div>
                                        </form>
                                    </div>
                                </dialog>


                                <!-- recipe delete modal -->
                                <dialog id="delete_modal_<?= $post->id ?>" class="modal">
                                    <div class="modal-box">
                                        <form method="dialog">
                                            <button
                                                class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                        </form>
                                        <p class="text-lg font-semibold py-0">Confirm Delete</p>

                                        <p class="py-2 mb-0 text-sm">
                                            Are you sure you want to delete
                                            <span class="italic text-error"><?= $post->title ?></span> ?
                                        </p>
                                        <div class="modal-action mt-0">
                                            <form method="dialog">
                                                <button class="btn">Cancel</button>
                                            </form>
                                            <form method="POST"
                                                action="<?= app_url('admin/dashboard/community/' . $post->id . '/delete') ?>">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-error">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                </dialog>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>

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

        </div>
    </div>

    <dialog id="create_post_modal" class="modal">
        <div class="modal-box max-w-2xl max-h-[85vh]! overflow-y-auto">
            <form method="dialog">
                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
            </form>

            <h3 class="text-lg font-semibold text-center mb-3">Create Post</h3>

            <form method="POST" enctype="multipart/form-data"
                action="<?= app_url('admin/dashboard/community/create') ?>">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    <div class="flex flex-col gap-1 col-span-2">
                        <label for="image" class="mb-2 block text-sm">Image</label>
                        <input type="file" id="image" name="image" value="<?= session_old_form('image') ?>" class="file-input min-w-full" placeholder="Optional image path">
                    </div>


                    <div class="flex flex-col gap-1 col-span-2">
                        <label class="text-sm">User ID</label>
                        <input name="user_id" class="input min-w-full border-base-300" value="<?= session_old_form('user_id') ?>"
                            required>
                    </div>

                    <div class="flex flex-col gap-1 col-span-2">
                        <label class="text-sm">Title</label>
                        <input name="title" class="input min-w-full border-base-300" value="<?= session_old_form('title') ?>"
                            required>
                    </div>

                    <div class="flex flex-col gap-1 col-span-2"">
                        <label class=" text-sm">Description</label>
                        <textarea id="description" name="description" rows="3" class="textarea min-w-full resize-y!" placeholder="Post description"><?= session_old_form('description') ?></textarea>
                    </div>

                    <div class="flex flex-col gap-1 col-span-2"">
                        <label class=" text-sm">Content</label>
                        <textarea id="content" name="content" rows="3" class="textarea min-w-full resize-y!" placeholder="Post content"><?= session_old_form('content') ?></textarea>
                    </div>

                </div>

                <div class="modal-action mt-3">
                    <button type="submit" class="btn btn-primary">Create Post</button>
                </div>
            </form>
        </div>
    </dialog>
</div>



@endsection


@push('scripts')
<script>
    document.addEventListener('alpine:init', function() {
        Alpine.store('bulk', {
            candidates: [],
            current_action: '',
            loading: false,

            get hasCandidates() {
                return this.candidates.length > 0;
            },

            isAllSelected() {
                const visibleIds = Array.from(document.querySelectorAll('.row-checkbox')).map(cb =>
                    Number(cb.dataset.id));
                return visibleIds.length > 0 && visibleIds.every(id => this.candidates.includes(
                    id));
            },

            toggleSelectAll(checked) {
                const visibleIds = Array.from(document.querySelectorAll('.row-checkbox')).map(cb =>
                    Number(cb.dataset.id));
                if (checked) {
                    this.candidates = [...visibleIds];
                } else {
                    this.candidates = [];
                }
            },

            toggleCandidate(id) {
                if (this.candidates.includes(id)) {
                    this.candidates = this.candidates.filter(i => i !== id);
                } else {
                    this.candidates.push(id);
                }
            },

            commit() {
                if (this.current_action === '') {
                    Toast.show('Please select a bulk action', {
                        type: 'error'
                    });
                    return;
                }
                if (!this.hasCandidates && !this.current_action.includes('_all')) {
                    Toast.show('Please select at least one post', {
                        type: 'error'
                    });
                    return;
                }
                const modal = document.getElementById(this.current_action);
                if (modal) modal.showModal();
            },
        });


    });
</script>
@endpush