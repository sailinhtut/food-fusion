@extends('layouts.admin_layout')

@section('admin_dashboard_content')

<div class="p-5 min-h-screen ">
    <p class="lg:text-lg font-semibold">Users</p>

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
            <button class="btn btn-sm shadow-none" onclick="create_user_modal.showModal()">Add User</button>
        </div>

        <dialog id="bulk_delete_selected" class="modal" x-data="{ loading: false }">
            <div class="modal-box relative">
                <form method="dialog">
                    <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                </form>

                <p class="text-lg font-semibold py-0">Confirm Delete</p>
                <p class="py-2 mb-0 text-sm">
                    Are you sure you want to delete
                    <span class="italic text-error">Selected Users</span>?
                </p>

                <template x-if="$store.bulk.hasCandidates">
                    <ul class="text-sm pl-10 list-decimal max-h-24 overflow-y-auto bg-base-200 p-3">
                        <template x-for="id in $store.bulk.candidates" :key="id">
                            <li x-text="'User ID: ' + id"></li>
                        </template>
                    </ul>
                </template>

                <div class="mt-3 modal-action">
                    <form method="dialog"><button class="btn" :disabled="loading">Cancel</button></form>

                    <form method="POST" action="<?= app_url('admin/dashboard/users/bulk/delete-selected') ?>"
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
                    <span class="text-error">All Users</span>?
                </p>

                <div class="modal-action">
                    <form method="dialog"><button class="btn" :disabled="loading">Cancel</button></form>

                    <form method="POST" action="<?= app_url('admin/dashboard/users/bulk/delete-all') ?>"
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
            <table class="table ">
                <thead>
                    <tr>
                        <th class="w-[10px]">
                            <input type="checkbox" class="checkbox checkbox-xs rounded-sm!" x-data
                                :checked="$store.bulk.isAllSelected()"
                                @change="$store.bulk.toggleSelectAll($el.checked)">
                        </th>
                        <th class="w-[50px]">No.</th>
                        <th class="w-[150px]">Profile</th>
                        <th class="w-[180px]">First Name</th>
                        <th class="w-[180px]">Last Name</th>
                        <th class="w-[200px]">Email</th>
                        <th class="w-[150px]">Role</th>
                        <th class="w-[150px]">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as  $i =>  $user): ?>
                        <tr>
                            <td>
                                <input type="checkbox" class="checkbox checkbox-xs rounded-sm! row-checkbox"
                                    data-id="<?= $user->id ?>" x-data
                                    :checked="$store.bulk.candidates.includes(<?= $user->id ?>)"
                                    @change="$store.bulk.toggleCandidate(<?= $user->id ?>)">
                            </td>
                            <td><?= (($page - 1) * $perPage) + ($i + 1) ?>.</td>
                            <td>
                                <div class="avatar">
                                    <div
                                        class="w-5 rounded-full ring ring-base-300 ring-offset-base-100 ring-offset-2">
                                        <img src="<?= app_url($user->profile ?? 'assets/images/blank_profile.png') ?>"
                                            alt="Profile" />
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div onclick="document.getElementById('detail_modal_<?= $user->id ?>').showModal()"
                                    class="cursor-default hover:underline"><?= $user->first_name ?></div>
                            </td>
                            <td>
                                <?= $user->last_name ?>
                            </td>

                            <td><?= $user->email ?></td>

                            <td>
                                <div class="badge badge-outline">
                                    <?= ucfirst($user->role) ?>
                                </div>
                            </td>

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
                                                onclick="document.getElementById('detail_modal_<?= $user->id ?>').showModal()">
                                                View Details
                                            </button>
                                        </li>
                                        <li><button
                                                onclick="document.getElementById('edit_modal_<?= $user->id ?>').showModal()">Edit</button>
                                        </li>
                                        <li>
                                            <button type="button" class="text-error"
                                                onclick="document.getElementById('delete_modal_<?= $user->id  ?>').showModal()">
                                                Delete
                                            </button>
                                        </li>
                                    </ul>
                                </div>

                                <!-- user detail modal -->
                                <dialog id="detail_modal_<?= $user->id ?>" class="modal">
                                    <div class="modal-box max-w-2xl max-h-[85vh] overflow-y-auto">
                                        <form method="dialog">
                                            <button
                                                class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                        </form>

                                        <h3 class="text-lg font-semibold text-center mb-3">
                                            User Details
                                        </h3>

                                        <div class="flex items-center justify-center mb-4">
                                            <div class="avatar">
                                                <div
                                                    class="w-20 rounded-full ring ring-base-300 ring-offset-base-100 ring-offset-2">
                                                    <img src="<?= app_url($user->profile ?? 'assets/images/blank_profile.png') ?>"
                                                        alt="Profile" />
                                                </div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">User ID</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $user->id ?>" readonly>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">First Name</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $user->first_name  ?>" readonly>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">Last Name</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $user->last_name  ?>" readonly>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">Email</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $user->email ?>" readonly>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">Role</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= ucfirst($user->role) ?>" readonly>
                                            </div>
                                            <div class="flex flex-col gap-1">
                                                <label class="text-sm">Created At</label>
                                                <input type="text"
                                                    class="input min-w-full focus:outline-none focus:ring-0 focus:border-base-300 cursor-default select-none"
                                                    value="<?= $user->created_at ? format_datetime($user->created_at) : '' ?>"
                                                    readonly>
                                            </div>
                                        </div>
                                        <div class="modal-action mt-6">
                                            <form method="dialog">
                                                <button class="btn btn-primary w-full">Close</button>
                                            </form>
                                        </div>
                                </dialog>

                                <!-- user edit modal -->
                                <dialog id="edit_modal_<?= $user->id ?>" class="modal">
                                    <div class="modal-box max-w-2xl max-h-[85vh] overflow-y-auto">
                                        <form method="dialog">
                                            <button
                                                class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                        </form>

                                        <h3 class="text-lg font-semibold text-center mb-3">Edit User</h3>

                                        <form method="POST" enctype="multipart/form-data"
                                            action="<?= app_url('admin/dashboard/users/' . $user->id . '/update') ?>">
                                            <?= csrf_field() ?>

                                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                                <div class="flex flex-col gap-1">
                                                    <label class="text-sm">First Name</label>
                                                    <input name="first_name" class="input min-w-full border-base-300"
                                                        value="<?= $user->first_name ?>" required>
                                                </div>

                                                <div class="flex flex-col gap-1">
                                                    <label class="text-sm">Last Name</label>
                                                    <input name="last_name" class="input min-w-full border-base-300"
                                                        value="<?= $user->last_name ?>" required>
                                                </div>

                                                <div class="flex flex-col gap-1">
                                                    <label class="text-sm">Email</label>
                                                    <input name="email" type="email"
                                                        class="input min-w-full border-base-300"
                                                        value="<?= $user->email ?>" required>
                                                </div>

                                                <div class="flex flex-col gap-1 md:col-span-2">
                                                    <label class="text-sm flex items-center">Reset Password <span
                                                            class="tooltip font-normal ml-3 z-50"
                                                            data-tip="Enter a new password for this user. Updating their password will automatically log them out from all sessions. Proceed with caution ⚠️.">
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke-width="1.5"
                                                                stroke="currentColor" class="size-4">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                                                            </svg>
                                                        </span></label>
                                                    <div x-data="{ show: false }" class="relative">
                                                        <input name="password" :type="show ? 'text' : 'password'"
                                                            class="input min-w-full border-base-300"
                                                            value="<?= session_old_form('password') ?>">
                                                        <span
                                                            class="absolute top-1/2 right-3 -translate-y-1/2 cursor-pointer z-20"
                                                            @click="show = !show">
                                                            <template x-if="!show">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="size-4">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M2.036 12.322a1.012 1.012 0 0 1 0-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178Z" />
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                                </svg>
                                                            </template>
                                                            <template x-if="show">
                                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                    viewBox="0 0 24 24" stroke-width="1.5"
                                                                    stroke="currentColor" class="size-4">
                                                                    <path stroke-linecap="round"
                                                                        stroke-linejoin="round"
                                                                        d="M3.98 8.223A10.477 10.477 0 0 0 1.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.451 10.451 0 0 1 12 4.5c4.756 0 8.773 3.162 10.065 7.498a10.522 10.522 0 0 1-4.293 5.774M6.228 6.228 3 3m3.228 3.228 3.65 3.65m7.894 7.894L21 21m-3.228-3.228-3.65-3.65m0 0a3 3 0 1 0-4.243-4.243m4.242 4.242L9.88 9.88" />
                                                                </svg>
                                                            </template>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="flex flex-col gap-1 md:col-span-2">
                                                    <label class="text-sm">Profile (Optional)</label>
                                                    <input name="profile" type="file"
                                                        class="file-input file-input-bordered min-w-full">
                                                </div>

                                                <div class="flex flex-col gap-1 md:col-span-2">
                                                    <label class="text-sm">Role</label>
                                                    <select name="role" class="select min-w-full border-base-300" required>
                                                        <option disabled selected>Select Role</option>
                                                        <option value="user" <?= $user->role == 'user' ? 'selected' : '' ?>>
                                                            User
                                                        </option>
                                                        <option value="admin" <?= $user->role == 'admin' ? 'selected' : '' ?>>
                                                            Admin
                                                        </option>
                                                    </select>
                                                </div>

                                                <div class="flex flex-col gap-1">
                                                    <div class="flex flex-row items-center gap-2">
                                                        <input type="checkbox" name="remove_profile"
                                                            class="checkbox checkbox-sm" value="1"
                                                            id="remove_profile">
                                                        <label class="text-sm" for="remove_profile">Remove Profile</label>
                                                    </div>
                                                </div>

                                            </div>

                                            <div class="modal-action mt-3">
                                                <button type="submit" class="btn btn-primary">Update User</button>
                                            </div>
                                        </form>
                                    </div>
                                </dialog>


                                <!-- user delete modal -->
                                <dialog id="delete_modal_<?= $user->id ?>" class="modal">
                                    <div class="modal-box">
                                        <form method="dialog">
                                            <button
                                                class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                                        </form>
                                        <p class="text-lg font-semibold py-0">Confirm Delete</p>

                                        <p class="py-2 mb-0 text-sm">
                                            Are you sure you want to delete
                                            <span class="italic text-error"><?= $user->name ?></span> ?
                                        </p>
                                        <div class="modal-action mt-0">
                                            <form method="dialog">
                                                <button class="btn">Cancel</button>
                                            </form>
                                            <form method="POST"
                                                action="<?= app_url('admin/dashboard/users/' . $user->id . '/delete') ?>">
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

    <dialog id="create_user_modal" class="modal">
        <div class="modal-box max-w-2xl max-h-[85vh] overflow-y-auto">
            <form method="dialog">
                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
            </form>

            <h3 class="text-lg font-semibold text-center mb-3">Create User</h3>

            <form method="POST" enctype="multipart/form-data"
                action="<?= app_url('admin/dashboard/users/create') ?>">
                <?= csrf_field() ?>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">

                    <div class="flex flex-col gap-1">
                        <label class="text-sm">First Name</label>
                        <input name="first_name" class="input min-w-full border-base-300" value="<?= session_old_form('first_name') ?>"
                            required>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm">Last Name</label>
                        <input name="last_name" class="input min-w-full border-base-300" value="<?= session_old_form('last_name') ?>"
                            required>
                    </div>

                    <div class="flex flex-col gap-1">
                        <label class="text-sm">Email</label>
                        <input name="email" type="email" class="input min-w-full border-base-300"
                            value="<?= session_old_form('email') ?>" required>
                    </div>

                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-sm">Password</label>
                        <div x-data="{ show: false }" class="relative">
                            <input name="password" :type="show ? 'text' : 'password'"
                                class="input min-w-full border-base-300" value="<?= session_old_form('password') ?>">
                            <span class="absolute top-1/2 right-3 -translate-y-1/2 cursor-pointer z-20"
                                @click="show = !show">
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

                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-sm">Profile</label>
                        <input name="profile" type="file" class="file-input file-input-bordered min-w-full">
                    </div>

                    <div class="flex flex-col gap-1 md:col-span-2">
                        <label class="text-sm">Role</label>
                        <select name="role" class="select min-w-full border-base-300" required>
                            <option disabled selected>Select Role</option>
                            <option value="user" <?= session_old_form('role') == 'user' ? 'selected' : '' ?>>
                                User
                            </option>
                            <option value="admin" <?= session_old_form('role') == 'admin' ? 'selected' : '' ?>>
                                Admin
                            </option>
                        </select>
                    </div>

                </div>

                <div class="modal-action mt-3">
                    <button type="submit" class="btn btn-primary">Create User</button>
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
                    Toast.show('Please select at least one user', {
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