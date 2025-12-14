@extends('layouts.web_layout')

@section('web_layout_content')
@component('landing_navbar')@endcomponent

<div class="min-h-screen bg-base-100 text-base-content">
    <section class="container mx-auto px-4 py-4 lg:px-20 lg:py-20">
        <div class="flex flex-col-reverse lg:flex-row items-center gap-8">
            <div class="w-full lg:w-6/12">
                <h1 class="text-xl sm:text-2xl lg:text-3xl font-bold leading-tight">
                    Welcome to {{ config('app.name', 'Food Community') }}
                </h1>
                <p class="mt-3 text-sm sm:text-base max-w-xl">
                    A joyful place to share recipes, culinary stories, and cooking resources.
                    Anyone can join to publish recipes, learn new techniques, and celebrate cuisines from everywhere.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <!-- <?php if (!auth()->check()): ?>
                       
                    <?php else: ?>
                        <a href="<?= app_url('login') ?>" class="btn btn-primary btn-md">
                            Join for free
                        </a>
                    <?php endif ?> -->
                     <button onclick="signup_modal.showModal()" class="btn btn-primary btn-md">
                        Join for free
                    </button>
                    <a href="<?= app_url('recipes') ?>" class="btn btn-outline btn-md">
                        Browse Recipes
                    </a>
                    <a href="<?= app_url('culinary_resources') ?>" class="btn btn-ghost btn-md">
                        Download Culinary Resources
                    </a>
                </div>

                <dialog class="modal" id="signup_modal">
                    <div class="modal-box max-w-sm! p-6"
                        x-data="{ registering: false, show: false }">

                        <form method="dialog">
                            <button class="btn btn-sm btn-circle btn-ghost absolute right-2 top-2">✕</button>
                        </form>

                        <div class="mb-4">
                            <img src="{{app_url('assets/images/app_logo.png')}}" class="w-24 mb-2 opacity-90">
                            <p class="text-xl font-semibold"><?= config('app.name') ?></p>
                            <p class="text-sm text-gray-500">Create your account</p>
                        </div>

                        <form method="POST"
                            action="{{app_url('register')}}"
                            @submit="registering=true"
                            class="flex flex-col">

                            <?= csrf_field() ?>

                            <div class="mb-3">
                                <label class="text-sm font-medium mb-1 block">First Name</label>
                                <input name="first_name"
                                    class="input w-full!"
                                    placeholder="First name"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="text-sm font-medium mb-1 block">Last Name</label>
                                <input name="last_name"
                                    class="input w-full!"
                                    placeholder="Last name"
                                    required>
                            </div>

                            <div class="mb-3">
                                <label class="text-sm font-medium mb-1 block">Email</label>
                                <input type="email"
                                    name="email"
                                    class="input w-full!"
                                    placeholder="Email address"
                                    required>
                            </div>

                            <div class="mb-4">
                                <label class="text-sm font-medium mb-1 block">Password</label>
                                <div class="relative">
                                    <input :type="show ? 'text' : 'password'"
                                        name="password"
                                        class="input w-full! pr-10"
                                        placeholder="Password"
                                        required>
                                    <span class="absolute right-3 top-1/2 -translate-y-1/2 cursor-pointer"
                                        @click="show=!show">
                                        <svg x-show="!show" xmlns="http://www.w3.org/2000/svg"
                                            class="size-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7
                                               -1.274 4.057-5.064 7-9.542 7
                                               -4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        <svg x-show="show" xmlns="http://www.w3.org/2000/svg"
                                            class="size-4" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 3l18 18" />
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M10.585 10.585a2 2 0 102.83 2.83" />
                                        </svg>
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between mt-2">
                                <button type="submit"
                                    class="btn btn-primary btn-sm"
                                    :disabled="registering">
                                    <span x-show="registering"
                                        class="loading loading-spinner loading-xs mr-2"></span>
                                    <span x-text="registering ? 'Creating…' : 'Create Account'"></span>
                                </button>

                                <a href="{{app_url('login')}}"
                                    class="text-xs link">
                                    Already have account?
                                </a>
                            </div>

                        </form>
                    </div>
                </dialog>


                <div class="mt-6 grid gap-3 grid-cols-6 place-items-start">
                    <div class="text-center">
                        <div class="font-bold">12k+</div>
                        <div class="text-xs text-gray-500">Recipes</div>
                    </div>
                    <div class="text-center">
                        <div class="font-bold">200+</div>
                        <div class="text-xs text-gray-500">Resources</div>
                    </div>
                    <div class="text-center">
                        <div class="font-bold">24/7</div>
                        <div class="text-xs text-gray-500">Support</div>
                    </div>
                    <div class="text-center">
                        <div class="font-bold">100%</div>
                        <div class="text-xs text-gray-500">Community Run</div>
                    </div>
                </div>
            </div>

            <div class="w-full lg:w-6/12">
                <div class="bg-white shadow-lg rounded-2xl p-4 glass cursor-default group">
                    <div class="relative rounded-lg overflow-hidden">
                        <img src="<?= app_url('assets/images/landing_page/cooking_chef_1.jpg') ?>" alt="Dish" class="w-full h-80 object-cover transition-all group-hover:scale-110">
                        <div class="absolute left-4 bottom-4 bg-black/40 text-white rounded px-3 py-1 text-xs">
                            Chef's pick: Summer Citrus Tart
                        </div>
                    </div>

                    <div class="mt-3 grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="flex items-start gap-3">
                            <img class="w-12 h-12 rounded-lg object-cover" src="<?= app_url('assets/images/landing_page/recipe_1.jpg') ?>" alt="member">
                            <div>
                                <div class="text-sm font-semibold">Amina Rahman</div>
                                <div class="text-xs text-secondary-content">Bengali home cook</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <img class="w-12 h-12 rounded-lg object-cover" src="<?= app_url('assets/images/landing_page/recipe_2.jpg') ?>" alt="member2">
                            <div>
                                <div class="text-sm font-semibold">Tomás Rivera</div>
                                <div class="text-xs text-secondary-content">Street-food chef</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 text-xs text-secondary-content">
                        Explore hand-picked recipes and community resources — small cards, minimal UI, fast to scan.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-4 py-4 lg:px-20 lg:py-20">
        <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-4 gap-6">

            <div class="card card-compact shadow-sm p-0 bg-secondary cursor-default">
                <div class="card-body p-0">
                    <h3 class="font-semibold text-lg">Share Recipes Easily</h3>
                    <p class="mt-2 text-sm text-secondary-content">Create step-by-step recipes with photos, tags, and estimated times. Community members can save and remix.</p>
                    <div class="">
                        <a href="<?= app_url('recipes') ?>" class="text-sm link">Explore recipes →</a>
                    </div>
                </div>
            </div>

            <div class="card card-compact shadow-sm p-0 bg-secondary cursor-default">
                <div class="card-body p-0">
                    <h3 class="font-semibold text-lg">Community Stories</h3>
                    <p class="mt-2 text-sm text-secondary-content">Read behind-the-dish stories, cultural memories, and member spotlights from cooks around the world.</p>
                    <div class="">
                        <a href="<?= app_url('community') ?>" class="text-sm link">Share experiences →</a>
                    </div>
                </div>
            </div>

            <div class="card card-compact shadow-sm p-0 bg-secondary cursor-default">
                <div class="card-body p-0">
                    <h3 class="font-semibold text-lg">Curated Resources</h3>
                    <p class="mt-2 text-sm text-secondary-content">Technique guides, pantry lists, and seasonal ingredient calendars — practical, curated, and compact.</p>
                    <div class="">
                        <a href="<?= app_url('culinary_resources') ?>" class="text-sm link">Download resources →</a>
                    </div>
                </div>
            </div>

            <div class="card card-compact shadow-sm p-0 bg-secondary cursor-default">
                <div class="card-body p-0">
                    <h3 class="font-semibold text-lg">Educational Resources</h3>
                    <p class="mt-2 text-sm text-secondary-content">
                        Access downloadable guides, infographics, and videos covering renewable energy concepts and environmental awareness topics.
                    </p>
                    <div>
                        <a href="<?= app_url('education_resources') ?>" class="text-sm link">Read resources →</a>
                    </div>
                </div>
            </div>

        </div>
    </section>


    <section class="container mx-auto px-4 py-4 lg:px-20 lg:py-20">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg lg:text-xl font-semibold">Share Recipes Easily</h2>
            <a href="<?= app_url('recipes') ?>" class="text-sm link">See All</a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Recipe card -->
            <article class="card bg-base-200 shadow-sm rounded-lg overflow-hidden cursor-default group">
                <img src="<?= app_url('assets/images/landing_page/recipe_5.jpg') ?>" alt="citrus tart" class="w-full h-40 object-cover group-hover:scale-110 transition-all">
                <div class="p-4">
                    <h3 class="font-semibold text-sm">Summer Citrus Tart</h3>
                    <p class="mt-1 text-xs text-gray-500">Preparation 30m • Cook 25m</p>
                    <div class="mt-3 flex justify-between items-center">
                        <a href="<?= app_url('recipes') ?>" class="btn btn-sm btn-outline">View</a>
                        <div class="text-xs text-gray-500">by Chef Amina</div>
                    </div>
                </div>
            </article>

            <article class="card bg-base-200 shadow-sm rounded-lg overflow-hidden cursor-default group">
                <img src="<?= app_url('assets/images/landing_page/recipe_4.jpg') ?>" alt="noodles" class="w-full h-40 object-cover group-hover:scale-110 transition-all">
                <div class="p-4">
                    <h3 class="font-semibold text-sm">Comfort Noodle Bowl</h3>
                    <p class="mt-1 text-xs text-gray-500">Preparation 15m • Cook 20m</p>
                    <div class="mt-3 flex justify-between items-center">
                        <a href="<?= app_url('recipes') ?>" class="btn btn-sm btn-outline">View</a>
                        <div class="text-xs text-gray-500">by Tomás</div>
                    </div>
                </div>
            </article>

            <article class="card bg-base-200 shadow-sm rounded-lg overflow-hidden cursor-default group">
                <img src="<?= app_url('assets/images/landing_page/recipe_3.jpg') ?>" alt="salad" class="w-full h-40 object-cover group-hover:scale-110 transition-all">
                <div class="p-4">
                    <h3 class="font-semibold text-sm">Charred Corn Salad</h3>
                    <p class="mt-1 text-xs text-gray-500">Preparation 10m • No cook</p>
                    <div class="mt-3 flex justify-between items-center">
                        <a href="<?= app_url('recipes') ?>" class="btn btn-sm btn-outline">View</a>
                        <div class="text-xs text-gray-500">by Lila</div>
                    </div>
                </div>
            </article>
        </div>
    </section>

    <section class="container mx-auto px-4 py-4 lg:px-20 lg:py-20">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg lg:text-xl font-semibold">Curated Resources</h2>
            <a href="<?= app_url('culinary_resources') ?>" class="text-sm link">See All</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="card p-4 bg-base-200 shadow-sm rounded-lg overflow-hidden cursor-default group">
                <h4 class="font-semibold text-sm">Knife Skills 101</h4>
                <p class="text-xs text-gray-500 mt-2">
                    Build confidence with foundational cutting techniques designed to improve precision, speed, and kitchen safety.
                </p>
                <div class="mt-3 text-sm">
                    <a href="<?= app_url('culinary_resources') ?>" class="link">Read →</a>
                </div>
            </div>

            <div class="card p-4 bg-base-200 shadow-sm rounded-lg overflow-hidden cursor-default group">
                <h4 class="font-semibold text-sm">Pantry Essentials</h4>
                <p class="text-xs text-gray-500 mt-2">
                    Explore a curated list of globally inspired pantry staples that make flavorful cooking easier and more spontaneous.
                </p>
                <div class="mt-3 text-sm">
                    <a href="<?= app_url('culinary_resources') ?>" class="link">Read →</a>
                </div>
            </div>

            <div class="card p-4 bg-base-200 shadow-sm rounded-lg overflow-hidden cursor-default group">
                <h4 class="font-semibold text-sm">Fermentation Basics</h4>
                <p class="text-xs text-gray-500 mt-2">
                    Learn the science, safety, and simple methods behind home fermentation, from classic pickles to vibrant kimchi.
                </p>
                <div class="mt-3 text-sm">
                    <a href="<?= app_url('culinary_resources') ?>" class="link">Read →</a>
                </div>
            </div>

        </div>
    </section>

    <section class="container mx-auto px-4 py-4 lg:px-20 lg:py-20">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg lg:text-xl font-semibold">Educational Resources</h2>
            <a href="<?= app_url('education_resources') ?>" class="text-sm link">See All</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="card p-4 bg-base-200 shadow-sm rounded-lg overflow-hidden">
                <h4 class="font-semibold text-sm">Intro to Renewable Energy</h4>
                <p class="text-xs text-gray-500 mt-2">
                    A clear and friendly overview of today’s clean energy systems—solar, wind, hydro—and how they are shaping a more sustainable future.
                </p>
                <div class="mt-3 text-sm">
                    <a href="<?= app_url('education_resources') ?>" class="link">Learn →</a>
                </div>
            </div>

            <div class="card p-4 bg-base-200 shadow-sm rounded-lg overflow-hidden">
                <h4 class="font-semibold text-sm">Sustainable Living Guide</h4>
                <p class="text-xs text-gray-500 mt-2">
                    Thoughtfully crafted tips that help individuals and families adopt greener daily routines without sacrificing convenience or comfort.
                </p>
                <div class="mt-3 text-sm">
                    <a href="<?= app_url('education_resources') ?>" class="link">Learn →</a>
                </div>
            </div>

            <div class="card p-4 bg-base-200 shadow-sm rounded-lg overflow-hidden">
                <h4 class="font-semibold text-sm">Energy-Saving Tips for Home</h4>
                <p class="text-xs text-gray-500 mt-2">
                    Practical, easy-to-apply strategies that reduce electricity usage, cut unnecessary costs, and improve overall household efficiency.
                </p>
                <div class="mt-3 text-sm">
                    <a href="<?= app_url('education_resources') ?>" class="link">Learn →</a>
                </div>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-4 py-4 lg:px-20 lg:py-20">
        <h2 class="text-lg lg:text-xl font-semibold">What Our Commnuity Says</h2>

        <div class="w-full grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 text-start mt-5">
            <div class="card cursor-default bg-base-100 p-4 shadow border border-base-300">
                <p>"FoodFusion helped me improve my home cooking dramatically!"</p>
                <h4 class="font-semibold text-secondary-content mt-1">— Sarah L.</h4>
            </div>

            <div class="card cursor-default bg-base-100 p-4 shadow border border-base-300">
                <p>"I love sharing my recipes in the community cookbook section!"</p>
                <h4 class="font-semibold text-secondary-content mt-1">— David K.</h4>
            </div>

            <div class="card cursor-default bg-base-100 p-4 shadow border border-base-300">
                <p>"The tutorials and downloadable guides are super helpful."</p>
                <h4 class="font-semibold text-secondary-content mt-1">— Maria P.</h4>
            </div>

            <div class="card cursor-default bg-base-100 p-4 shadow border border-base-300">
                <p>"The step-by-step lessons helped me improve my cooking faster than I expected."</p>
                <h4 class="font-semibold text-secondary-content mt-1">— Olivia M.</h4>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-4 py-4 lg:px-20 lg:py-20">
        <h2 class="text-lg lg:text-xl font-semibold text-center">Big Dreams Start Small !</h2>

        <div class="flex flex-col lg:flex-row gap-4 group overflow-hidden mt-5">
            <!-- Item 1 -->
            <div class="flex-1 transition-all duration-500 ease-out group-hover:flex-[0.5] hover:flex-[5]">
                <img src="<?= app_url('assets/images/landing_page/cooking_chef_2.jpg') ?>"
                    class="w-full h-32 lg:h-[500px] object-cover group-hover:object-cover hover:object-fill rounded-xl shadow transition-all duration-500 ease-out group-hover:opacity-90 group-hover:blur-xs hover:blur-none hover:opacity-100">
            </div>

            <!-- Item 2 -->
            <div class="flex-1 transition-all duration-500 ease-out group-hover:flex-[0.8] hover:flex-[5]">
                <img src="<?= app_url('assets/images/landing_page/cooking_chef_3.jpg') ?>"
                    class="w-full h-32 lg:h-[500px] object-cover group-hover:object-cover hover:object-fill rounded-xl shadow transition-all duration-500 ease-out group-hover:opacity-90 group-hover:blur-xs hover:blur-none hover:opacity-100">
            </div>

            <!-- Item 3 -->
            <div class="flex-1 transition-all duration-500 ease-out group-hover:flex-[0.8] hover:flex-[5]">
                <img src="<?= app_url('assets/images/landing_page/cooking_chef_4.jpg') ?>"
                    class="w-full h-32 lg:h-[500px] object-cover group-hover:object-cover hover:object-fill rounded-xl shadow transition-all duration-500 ease-out group-hover:opacity-90 group-hover:blur-xs hover:blur-none hover:opacity-100">
            </div>

            <!-- Item 4 -->
            <div class="flex-1 transition-all duration-500 ease-out group-hover:flex-[0.8] hover:flex-[5]">
                <img src="<?= app_url('assets/images/landing_page/cooking_chef_5.jpg') ?>"
                    class="w-full h-32 lg:h-[500px] object-cover group-hover:object-cover hover:object-fill rounded-xl shadow transition-all duration-500 ease-out group-hover:opacity-90 group-hover:blur-xs hover:blur-none hover:opacity-100">
            </div>

            <!-- Item 5 -->
            <div class="flex-1 transition-all duration-500 ease-out group-hover:flex-[0.8] hover:flex-[5]">
                <img src="<?= app_url('assets/images/landing_page/cooking_chef_6.jpg') ?>"
                    class="w-full h-32 lg:h-[500px] object-cover group-hover:object-cover hover:object-fill rounded-xl shadow transition-all duration-500 ease-out group-hover:opacity-90 group-hover:blur-xs hover:blur-none hover:opacity-100">
            </div>
        </div>
    </section>


    <section class="px-6 pb-16 text-center max-w-3xl mx-auto lg:py-20">
        <h1 class="text-lg lg:text-xl font-semibold">What's Next ?</h1>
        <p class="text-secondary-content mb-6 mt-5">
            A vibrant community celebrating home cooking, creativity, and global cuisines.
            Discover recipes, share your own creations, and learn new culinary techniques.
        </p>

        <div class="flex flex-wrap justify-center gap-4">
            <a href="<?= app_url('recipes') ?>" class="btn btn-primary">Official Recipes</a>
            <a href="<?= app_url('community') ?>" class="btn btn-outline">Community Cookbook</a>
            <a href="<?= app_url('culinary_resources') ?>" class="btn btn-outline">Culinary Resources</a>
            <a href="<?= app_url('education_resources') ?>" class="btn btn-outline">Education Resources</a>
            <a href="<?= app_url('contact') ?>" class="btn btn-outline">Contact Us</a>
            <a href="<?= app_url('about') ?>" class="btn btn-outline">About Us</a>
        </div>
    </section>

    <section class="px-6 pb-16 max-w-7xl mx-auto lg:py-20">
        <div class="container mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <h4 class="text-lg lg:text-xl font-semibold">Start sharing your food story</h4>
                <p class="text-xs text-secondary-content mt-1">Fast upload, friendly community, and practical resources — everything in one place.</p>
            </div>
            <div class="flex gap-3">
                <a href="<?= app_url('register') ?>" class="btn btn-primary">Sign up</a>
                <a href="<?= app_url('recipes') ?>" class="btn btn-outline">Explore</a>
            </div>
        </div>
    </section>

</div>

@component('web_footer')@endcomponent

@endsection

@push('scripts')
<script>
</script>
@endpush