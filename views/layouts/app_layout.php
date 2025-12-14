<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="<?= app_url('favicon.ico') ?>" type="image/x-icon">

    <script src="<?= app_url('assets/js/library/tailwind_browser_plugin.js') ?>"></script>
    <link rel="stylesheet" href="<?= app_url('assets/css/app.css') ?>">
    <script src="<?= app_url('assets/js/app.js') ?>"></script>

    @hasNotSection('meta_data')
    <title><?= config('app.name') ?></title>
    <meta name="description" content="<?= config('app.description') ?>">
    <meta name="keywords" content="food, cooking, chef, culinary, cook book, kitchen hack, delicious foods">
    <meta name="author" content="<?= config('app.name') ?>">
    <meta name="robots" content="index, follow">

    <!-- Open Graph -->
    <meta property="og:title" content="<?= config('app.name') ?>" />
    <meta property="og:description" content="<?= config('app.description') ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?= app_url() ?>" />
    <meta property="og:image" content="<?= app_url('assets/images/app_logo.png') ?>" />
    <meta property="og:site_name" content="<?= config('app.name') ?>" />

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= config('app.name') ?>">
    <meta name="twitter:description" content="">
    <meta name="twitter:image" content="<?= app_url('assets/images/app_logo.png') ?>">
    @endhasNotSection

    @yield('meta_data')

</head>

<body>
    <main>
        @yield('content')
    </main>

    <?php if (session_flash_exist('success') || session_flash_exist('error')): ?>
        <div class="toast fixed bottom-4 right-4 z-50 space-y-2">
            <?php if (session_flash_exist('success')): ?>
                <div id="status-success"
                    class="alert flex justify-between items-center shadow-lg border rounded-lg
                       bg-black text-white border-gray-700 transition-all">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="1.5" stroke="currentColor" class="size-6 stroke-green-500">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{session_flash('success')}}</span>
                    </div>
                    <button type="button" class="btn btn-xs btn-circle ml-2" onclick="this.parentElement.remove()">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4/5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            <?php endif ?>

            <?php if (session_flash_exist('error')): ?>
                <div id="status-error"
                    class="alert flex justify-between items-center shadow-lg border rounded-lg text-red-500
                       bg-black border-gray-700 transition-all">
                    <div class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6 stroke-red-500">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <span>{{session_flash('error')}}</span>
                    </div>
                    <button type="button" class="btn btn-xs btn-circle ml-2" onclick="this.parentElement.remove()">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            <?php endif ?>
        </div>
    <?php endif ?>

    <dialog class="modal" id="logout_modal">
        <div class="modal-box">
            <form method="dialog">
                <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
            </form>
            <p class="font-semibold py-0">Log Out</p>
            <p class="py-2 mb-0">Are you sure you want to log out?</p>
            <div class="modal-action mt-0">
                <form method="dialog">
                    <button class="btn">Close</button>
                </form>
                <form action="{{app_url('logout')}}">
                    <button type="submit" class="btn btn-error">Logout</button>
                </form>
            </div>
        </div>
    </dialog>

    <div
        x-data="{ cookie: localStorage.getItem('ff_cookie') !== 'yes' }"
        x-show="cookie"
        x-cloak
        class="fixed bottom-4 right-4 bg-secondary border border-base-300 shadow-lg p-4 rounded-sm max-w-sm glass flex items-start">
        <div>
            <p class="text-sm mb-3">
                We use cookies to enhance your browsing experience.
            </p>
            <div class="grid grid-cols-2 gap-3">
                <button
                    class="btn btn-primary btn-sm w-full"
                    @click="localStorage.setItem('ff_cookie','yes'); cookie=false;">
                    Accept Cookies
                </button>
                <button
                    class="btn btn-outline btn-sm w-full"
                    @click="localStorage.removeItem('ff_cookie');window.location.href='<?= app_url('clear-cookie') ?>'">
                    Decline
                </button>
            </div>
        </div>
        <button class="btn btn-xs btn-circle" @click="cookie=false">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-3">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>


    @stack('scripts')

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            Alpine.start();
        });
    </script>

</body>

</html>