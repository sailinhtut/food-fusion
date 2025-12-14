@extends('layouts.app_layout')
@section('content')
<nav
    class="z-50 bg-base-100 border-b border-base-300 sticky top-0 flex flex-row justify-between items-center px-2 lg:px-3 py-0 !h-[50px] ">
    <a href="{{ config('app.admin_logo_link') }}"
        class="my-0 flex flex-row items-center text-sm lg:text-base font-semibold">
        <img src="<?= app_url('assets/images/app_logo.png') ?>" alt="<?= config('app.name') ?> Admin Panel" class="h-6 mr-2 text-sm">
        <?= config('app.name') ?> Admin Dashboard
    </a>

    <ul class="my-0 hidden lg:flex flex-row items-center px-1 gap-5">
        <?php if (auth()->check()): ?>
            <div class="dropdown dropdown-end">
                <label tabindex="0" class="btn btn-circle avatar size-6">
                    <img src="<?= app_url(auth()->user()->profile ?? 'assets/images/blank_profile.png') ?>" alt="Profile" class="rounded-full">
                </label>
                <ul tabindex="0" class="menu dropdown-content mt-3 p-2 shadow bg-base-100 rounded-box min-w-36">
                    <li><a href="<?= app_url('profile') ?>">Profile</a></li>
                    <li>
                        <button onclick="logout_modal.showModal()">Logout</button>
                    </li>
                </ul>
            </div>
        <?php else: ?>
            <li><a href="<?= app_url('login') ?>">Log In</a></li>
        <?php endif ?>
    </ul>

    <!-- Mobile Drawer -->
    <div class="flex-none lg:hidden">
        <div class="drawer drawer-start">
            <input id="mobile-drawer" type="checkbox" class="drawer-toggle" />
            <div class="drawer-content">
                <label for="mobile-drawer" class="btn btn-ghost btn-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </label>
            </div>
            <div class="drawer-side">
                <label for="mobile-drawer" aria-label="close sidebar" class="drawer-overlay"></label>

                <ul class="menu w-60 min-h-full bg-base-100 gap-1">
                    <div class="flex  justify-between items-center gap-2 px-2 py-1">
                        <div class="flex gap-2 items-center">
                            <img src="<?= app_url('assets/images/app_logo.png') ?>" alt="<?= config('app.name') ?>" class="size-6">
                            <span class="font-semibold">
                                <?= config('app.name') ?> Dashboard
                            </span>
                        </div>
                        <button x-data class="btn-square top-10 right-10 transition-all duration-300 hover:scale-110"
                            @click="$store.theme.toggle()">
                            <span x-show="$store.theme.current === 'light'">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="size-5">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3v2.25m6.364.386-1.591 1.591M21 12h-2.25m-.386 6.364-1.591-1.591M12 18.75V21m-4.773-4.227-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z" />
                                </svg>
                            </span>

                            <span x-show="$store.theme.current === 'dark'">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="size-5 stroke-amber-500">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21.752 15.002A9.72 9.72 0 0 1 18 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 0 0 3 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 0 0 9.002-5.998Z" />
                                </svg>
                            </span>
                        </button>
                    </div>

                    <li><a href="<?= app_url('admin/dashboard/users') ?>" class="<?= is_uri('admin/dashboard/users')  ? 'bg-primary text-primary-content' : ''  ?>">Users</a>
                    </li>

                    <div class="collapse collapse-arrow p-0 m-0 py-0">
                        <input type="checkbox" <?= is_uri('/admin/dashboard/recipes') || is_uri('/admin/dashboard/recipes/*') ? 'checked' : ''  ?> />
                        <div class="collapse-title px-3! py-2! my-0 mb-0 ">
                            Recipe
                        </div>
                        <div class="collapse-content m-0 pl-5">
                            <ul class="w-full space-y-1">
                                <li><a href="<?= app_url('/admin/dashboard/recipes') ?>"
                                        class="
                                        <?= is_uri('/admin/dashboard/recipes') ? 'bg-primary text-primary-content' : ''  ?>">Recipes</a>
                                </li>
                                <li><a href="<?= app_url('/admin/dashboard/recipes/categories') ?>"
                                        class="
                                        <?= is_uri('/admin/dashboard/recipes/categories') ? 'bg-primary text-primary-content' : ''  ?>">Categories</a>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <li><a href="<?= app_url('admin/dashboard/community') ?>" class="<?= is_uri('admin/dashboard/community') ? 'bg-primary text-primary-content' : ''  ?>">Community</a>
                    </li>

                    <li><a href="<?= app_url('admin/dashboard/culinary_resources') ?>" class="<?= is_uri('admin/dashboard/culinary_resources') ? 'bg-primary text-primary-content' : ''  ?>">Culinary Resources</a>
                    </li>

                    <li><a href="<?= app_url('admin/dashboard/culinary_resources') ?>" class="<?= is_uri('admin/dashboard/culinary_resources') ? 'bg-primary text-primary-content' : ''  ?>">Education Resources</a>
                    </li>

                    <li><a href="<?= app_url('admin/dashboard/contact_messages') ?>" class="<?= is_uri('admin/dashboard/contact_messages') ? 'bg-primary text-primary-content' : ''  ?>">Contact Messages</a>
                    </li>

                    <li>
                        <button onclick="logout_modal.showModal()">Logout</button>
                    </li>

                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Site Bar -->
<div class="flex flex-row flex-nowrap p-0 m-0">
    <div
        class="shrink-0 hidden lg:flex w-[220px] h-[calc(100vh-50px)] overflow-y-auto advanced-scrollbar sticky top-[50px] border-r border-base-300 flex-col justify-between">
        <div>
            <ul class="min-w-full menu mt-1 p-2 gap-0">
                <li><a href="<?= app_url('admin/dashboard/users') ?>"
                        class="<?= is_uri('admin/dashboard/users') ? 'bg-primary text-primary-content' : '' ?>">Users</a>
                </li>


                <div class="collapse collapse-arrow p-0 m-0">
                    <input type="checkbox"
                        <?= is_uri('admin/dashboard/recipes') || is_uri('admin/dashboard/recipes/*') ? 'checked' : ''  ?> />
                    <div class="collapse-title px-3! py-1.5!">
                        Recipe
                    </div>
                    <div class="collapse-content m-0 pl-5">
                        <ul class="w-full space-y-1">
                            <li><a href="<?= app_url('admin/dashboard/recipes') ?>"
                                    class="<?= is_uri('admin/dashboard/recipes') ? 'bg-primary text-primary-content' : '' ?>">Recipes</a>
                            </li>
                            <li><a href="<?= app_url('admin/dashboard/recipes/categories') ?>"
                                    class="<?= is_uri('admin/dashboard/recipes/categories') ? 'bg-primary text-primary-content' : '' ?>">Categories</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <li><a href="<?= app_url('admin/dashboard/community') ?>"
                        class="<?= is_uri('admin/dashboard/community') ? 'bg-primary text-primary-content' : '' ?>">Community</a>
                </li>

                <li><a href="<?= app_url('admin/dashboard/culinary_resources') ?>"
                        class="<?= is_uri('admin/dashboard/culinary_resources') ? 'bg-primary text-primary-content' : '' ?>">Culinary Resources</a>
                </li>

                <li><a href="<?= app_url('admin/dashboard/education_resources') ?>"
                        class="<?= is_uri('admin/dashboard/education_resources') ? 'bg-primary text-primary-content' : '' ?>">Education Resources</a>
                </li>

                <li><a href="<?= app_url('admin/dashboard/contact_messages') ?>"
                        class="<?= is_uri('admin/dashboard/contact_messages') ? 'bg-primary text-primary-content' : '' ?>">Contact Messages</a>
                </li>
            </ul>
        </div>
        <button type="button" class="btn btn-outline btn-error mx-5 mb-3" onclick="logout_modal.showModal()">
            Log Out
        </button>
    </div>

    <div class="w-full overflow-x-auto">
        @yield('admin_dashboard_content')
    </div>
</div>
@endsection