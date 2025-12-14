<nav class="px-2 lg:px-3 py-3 bg-base-100 border-b border-base-300 flex justify-between sticky top-0 !z-50">
    <a href="{{app_url()}}" class="text-xl flex flex-row items-center gap-1">
        <img src="<?= app_url('assets/images/app_logo.png') ?>" alt="<?= config('app.name') ?>" class="size-8">
        <div class="text-sm lg:text-lg font-semibold">
            <?= config('app.name') ?>
        </div>
    </a>
    <div class="hidden lg:flex items-center gap-3">
        <a href="<?= app_url('/recipes') ?>" class="hover:text-primary hover:underline underline-offset-5 transition-all duration-100 hover:underline-offset-4 <?= is_uri('/recipes') || is_uri('/recipes/*') ? 'underline text-primary' : ''  ?>">Recipes Collection</a>
        <a href="<?= app_url('/community') ?>" class="hover:text-primary hover:underline underline-offset-5 transition-all duration-100 hover:underline-offset-4 <?= is_uri('/community') || is_uri('/community/*') ? 'underline text-primary' : ''  ?>">Food Commnuity</a>
        <a href="<?= app_url('/culinary_resources') ?>" class="hover:text-primary hover:underline underline-offset-5 transition-all duration-100 hover:underline-offset-4 <?= is_uri('/culinary_resources') || is_uri('/culinary_resources/*') ? 'underline text-primary' : ''  ?>">Culinary Resources</a>
        <a href="<?= app_url('/education_resources') ?>" class="hover:text-primary hover:underline underline-offset-5 transition-all duration-100 hover:underline-offset-4 <?= is_uri('/education_resources') || is_uri('/education_resources/*') ? 'underline text-primary' : ''  ?>">Educational Resources</a>

        <button x-data class="btn-square top-10 right-10 transition-all duration-300 hover:scale-110 hover:rotate-90"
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

        <div class="dropdown dropdown-end">
            <button tabindex="0" class="btn btn-ghost btn-circle">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
            <ul tabindex="0" class="dropdown-content menu p-2 shadow bg-base-100 rounded-box min-w-36">
                <?php if (auth()->check()): ?>
                    <li><a href="<?= app_url('profile') ?>">Profile</a></li>
                <?php endif; ?>
                <?php if (auth()->isAdmin()): ?>
                    <li><a href="<?= app_url('admin/dashboard/users') ?>">Admin Panel</a></li>
                <?php endif; ?>
                <?php if (auth()->check()): ?>
                    <li><button class="text-error" onclick="logout_modal.showModal()">Logout</button></li>
                <?php else: ?>
                    <li><a href="<?= app_url('login') ?>">Log In</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>

    <div class="lg:hidden flex flex-row items-center gap-3">
        <div class="drawer drawer-start !lg:hidden">
            <input id="mobile-drawer" type="checkbox" class="drawer-toggle" />
            <div class="drawer-content">
                <label for="mobile-drawer" class="btn btn-ghost btn-circle">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </label>
            </div>
            <div class="drawer-side">
                <label for="mobile-drawer" aria-label="close sidebar" class="drawer-overlay"></label>

                <ul class="menu min-w-60 min-h-full bg-base-100 text-base-content space-y-2 relative">
                    <div class="flex  justify-between items-center gap-2 px-2 py-1">
                        <div class="flex gap-2 items-center">
                            <img src="<?= app_url('assets/images/app_logo.png') ?>" alt="<?= config('app.name') ?>" class="size-6">
                            <span class="font-semibold">
                                <?= config('app.name') ?>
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
                    <li>
                        <a href="<?= app_url('') ?>"
                            class="<?= is_uri('/') ? 'bg-primary text-primary-content' : ''  ?>">
                            Home
                        </a>
                    </li>
                    <li>
                        <a href="<?= app_url('recipes') ?>"
                            class="<?= is_uri('/recipes') || is_uri('/recipes/*') ? 'bg-primary text-primary-content' : ''  ?>">
                            Recipe Collection
                        </a>
                    </li>
                    <li>
                        <a href="<?= app_url('community') ?>"
                            class="<?= is_uri('/community') || is_uri('/community/*') ? 'bg-primary text-primary-content' : ''  ?>">
                            Food Community
                        </a>
                    </li>
                    <li>
                        <a href="<?= app_url('culinary_resources') ?>"
                            class="<?= is_uri('/culinary_resources') || is_uri('/culinary_resources/*') ? 'bg-primary text-primary-content' : ''  ?>">
                            Culinary Resources
                        </a>
                    </li>
                    <li>
                        <a href="<?= app_url('education_resources') ?>"
                            class="<?= is_uri('/education_resources') || is_uri('/education_resources/*') ? 'bg-primary text-primary-content' : ''  ?>">
                            Educational Resources
                        </a>
                    </li>
                    <?php if (auth()->check()): ?>
                        <li>
                            <a href="<?= app_url('profile') ?>"
                                class="<?= is_uri('/profile') ? 'bg-primary text-primary-content' : ''  ?>">
                                Profile
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (auth()->isAdmin()): ?>
                        <li>
                            <a href="<?= app_url('admin/dashboard/users') ?>"
                                class="<?= is_uri('/admin/dashboard/users') ? 'bg-primary text-primary-content' : ''  ?>">
                                Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>
                    <?php if (auth()->check()): ?>
                        <li>
                            <button onclick="logout_modal.showModal()">Logout</button>
                        </li>
                    <?php else: ?>
                        <li>
                            <a href="<?= app_url('login') ?>">
                                Log In
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </div>
</nav>