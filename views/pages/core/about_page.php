@extends('layouts.web_layout')

@section('web_layout_content')

@component('web_navbar')@endcomponent

<div class="p-3 lg:p-7 max-w-4xl mx-auto">
    <p class="text-xl md:text-2xl font-semibold mb-4">About Us</p>
    <p class="leading-relaxed mb-6">
        Welcome to <span class="font-semibold"><?= config('app.name') ?></span>,
        your go-to destination for discovering delicious recipes, culinary inspiration,
        and a vibrant food-loving community. We bring together passionate home cooks,
        food enthusiasts, and learners in one place where flavor meets creativity.
    </p>

    <p class="text-lg font-semibold mb-3">What We Do</p>
    <p class="leading-relaxed mb-6">
        At <?= config('app.name') ?>, we curate a diverse collection of recipes,
        cooking guides, and educational food resources designed to support every
        stage of your culinary journey. Whether you are a beginner, a busy home cook,
        or an aspiring chef, we help you cook smarter, healthier, and more confidently.
    </p>

    <p class="text-lg font-semibold mb-3">Our Features</p>
    <ul class="list-disc list-inside space-y-2 mb-6">
        <li>Step-by-step recipes with preparation and cooking details</li>
        <li>Community posts to share cooking experiences and tips</li>
        <li>Culinary and educational resources for skill development</li>
        <li>User profiles to save favorite recipes and resources</li>
        <li>Recipe tags, dietary preferences, and difficulty filters</li>
        <li>Clean, responsive design for seamless browsing on any device</li>
        <li>Continuous updates with fresh content and new features</li>
    </ul>

    <p class="text-lg font-semibold mb-3">Our Vision</p>
    <p class="leading-relaxed mb-6">
        We believe food has the power to connect people and cultures.
        Our vision is to build a welcoming platform that inspires creativity,
        encourages learning, and supports a healthier relationship with food.
        <?= config('app.name') ?> is more than a recipe site — it’s a place
        where great food stories begin.
    </p>


    <div class="mt-8">
        <a href="<?= app_url("recipes") ?>" class="btn btn-primary">
            Explore More Foods
        </a>
    </div>
</div>

@component('web_footer')@endcomponent

@endsection