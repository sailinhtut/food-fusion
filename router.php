<?php

require_once  __DIR__ . "/src/core/controllers/AppController.php";
require_once  __DIR__ . "/src/auth/middlewares/AuthMiddleware.php";
require_once  __DIR__ . "/src/auth/controllers/AuthController.php";
require_once  __DIR__ . "/src/receipe/controllers/RecipeController.php";
require_once  __DIR__ . "/src/auth/controllers/AdminAuthController.php";
require_once  __DIR__ . "/src/receipe/controllers/AdminRecipeController.php";
require_once  __DIR__ . "/src/receipe/controllers/AdminRecipeCategoryController.php";
require_once  __DIR__ . "/src/community/controllers/CommunityPostController.php";
require_once  __DIR__ . "/src/community/controllers/AdminCommunityPostController.php";
require_once  __DIR__ . "/src/culinary_resource/controllers/CulinaryResourceController.php";
require_once  __DIR__ . "/src/culinary_resource/controllers/AdminCulinaryResourceController.php";
require_once  __DIR__ . "/src/education_resource/controllers/EducationResourceController.php";
require_once  __DIR__ . "/src/education_resource/controllers/AdminEducationResourceController.php";
require_once  __DIR__ . "/src/contact_message/controllers/ContactMessageController.php";
require_once  __DIR__ . "/src/contact_message/controllers/AdminContactMessageController.php";
require_once  __DIR__ . "/src/core/controllers/PopulationController.php";



// Test Routes
Router::get("/debug", fn() => View::render('pages.debug_page'));
Router::post("/test", function () {
    log_message("Suspected Action Occured. Unknown IP Tracked.", "DANGER");
    return json("Done");
});
Router::post('/populate-dummpy-data', [PopulationController::class, 'populate']);


// App Pages
Router::get('/', fn() => View::render('pages.landing_page'));
Router::get('/about', fn() => View::render('pages.core.about_page'));
Router::get('/contact', fn() => View::render('pages.core.contact_page'));
Router::get('/about', fn() => View::render('pages.core.about_page'));
Router::get('/privacy', fn() => View::render('pages.core.privacy_page'));
Router::get('/terms', fn() => View::render('pages.core.terms_page'));
Router::get('/clear-cookie', fn() => remove_all_cookies());


// Auth Routes
Router::get('/login', fn() => View::render('pages.auth.login_page'));
Router::get('/register', fn() => View::render('pages.auth.register_page'));
Router::get('/forgot-password', fn() => View::render('pages.auth.forgot_password_page'));
Router::get('/profile', fn() => AuthController::profile())->middlewares(AuthMiddleware::class);


// Auth Routes
Router::post('/login', [AuthController::class, 'login']);
Router::post('/register', [AuthController::class, 'register']);
Router::get('/logout',  [AuthController::class, 'logout'])->middlewares(AuthMiddleware::class);
Router::post('/profile/{id}', [AuthController::class, 'updateProfile'])->middlewares(AuthMiddleware::class);
Router::post('/profile/{id}/delete', [AuthController::class, 'deleteProfile'])->middlewares(AuthMiddleware::class);


// Recipe Routes
Router::get('/recipes', [RecipeController::class, 'index']);
Router::get('/recipes/search', [RecipeController::class, 'search']);
Router::get('/recipes/create', [RecipeController::class, 'create'])->middlewares(AuthMiddleware::class);
Router::post('/recipes/store', [RecipeController::class, 'store'])->middlewares(AuthMiddleware::class);
Router::get('/recipes/{id}', [RecipeController::class, 'show']);
Router::get('/recipes/{id}/edit', [RecipeController::class, 'edit'])->middlewares(AuthMiddleware::class);
Router::post('/recipes/{id}/update', [RecipeController::class, 'update'])->middlewares(AuthMiddleware::class);
Router::get('/recipes/{id}/delete', [RecipeController::class, 'destroy'])->middlewares(AuthMiddleware::class);


// Community Routes
Router::get('/community', [CommunityPostController::class, 'viewIndexPage']);
Router::get('/community/search', [CommunityPostController::class, 'viewSearchPage']);
Router::get('/community/create', [CommunityPostController::class, 'viewCreatePage'])->middlewares(AuthMiddleware::class);
Router::post('/community/create', [CommunityPostController::class, 'createPost'])->middlewares(AuthMiddleware::class);
Router::get('/community/{id}', [CommunityPostController::class, 'viewDetailPage']);
Router::get('/community/{id}/update', [CommunityPostController::class, 'viewEditPage'])->middlewares(AuthMiddleware::class);
Router::post('/community/{id}/update', [CommunityPostController::class, 'updatePost'])->middlewares(AuthMiddleware::class);
Router::get('/community/{id}/delete', [CommunityPostController::class, 'deletePost'])->middlewares(AuthMiddleware::class);


// Culinary Resource Pages
Router::get('/culinary_resources', [CulinaryResourceController::class, 'viewIndexPage']);
Router::get('/culinary_resources/search', [CulinaryResourceController::class, 'viewSearchPage']);
Router::get('/culinary_resources/{id}', [CulinaryResourceController::class, 'viewDetailPage']);


// Education Resource Pages
Router::get('/education_resources', [EducationResourceController::class, 'viewIndexPage']);
Router::get('/education_resources/search', [EducationResourceController::class, 'viewSearchPage']);
Router::get('/education_resources/{id}', [EducationResourceController::class, 'viewDetailPage']);

Router::post('/contact_messages/create', [ContactMessageController::class, 'createMessage']);

// Admin User Routes
Router::post("/admin/dashboard/users/bulk/delete-selected", [AdminAuthController::class, 'deleteSelectedUsers'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/users/bulk/delete-all", [AdminAuthController::class, 'deleteAllUsers'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/users/create", [AdminAuthController::class, 'createUser'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/users/{id}/update", [AdminAuthController::class, 'updateUser'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/users/{id}/delete", [AdminAuthController::class, 'deleteUser'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/users", [AdminAuthController::class, 'index'])->middlewares(AuthMiddleware::class);

// Admin Recipe Category Routes
Router::post("/admin/dashboard/recipes/categories/bulk/delete-selected", [AdminRecipeCategoryController::class, 'deleteSelectedCategories'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/categories/bulk/delete-all", [AdminRecipeCategoryController::class, 'deleteAllCategories'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/categories/create", [AdminRecipeCategoryController::class, 'createCategory'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/categories/{id}/update", [AdminRecipeCategoryController::class, 'updateCategory'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/categories/{id}/delete", [AdminRecipeCategoryController::class, 'deleteCategory'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/recipes/categories", [AdminRecipeCategoryController::class, 'index'])->middlewares(AuthMiddleware::class);

// Admin Recipe Routes
Router::post("/admin/dashboard/recipes/bulk/delete-selected", [AdminRecipeController::class, 'deleteSelectedRecipes'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/bulk/delete-all", [AdminRecipeController::class, 'deleteAllRecipes'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/recipes/create", [AdminRecipeController::class, 'viewCreateRecipePage'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/create", [AdminRecipeController::class, 'createRecipe'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/recipes/{id}/update", [AdminRecipeController::class, 'viewEditRecipePage'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/{id}/update", [AdminRecipeController::class, 'updateRecipe'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/recipes/{id}/delete", [AdminRecipeController::class, 'deleteRecipe'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/recipes", [AdminRecipeController::class, 'index'])->middlewares(AuthMiddleware::class);


// Admin Community Routes
Router::post("/admin/dashboard/community/bulk/delete-selected", [AdminCommunityPostController::class, 'deleteSelectedPosts'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/community/bulk/delete-all", [AdminCommunityPostController::class, 'deleteAllPosts'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/community/create", [AdminCommunityPostController::class, 'createPost'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/community/{id}/update", [AdminCommunityPostController::class, 'updatePost'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/community/{id}/delete", [AdminCommunityPostController::class, 'deletePost'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/community", [AdminCommunityPostController::class, 'viewIndexPage'])->middlewares(AuthMiddleware::class);


// Admin Culinary Resource Routes
Router::post("/admin/dashboard/culinary_resources/bulk/delete-selected", [AdminCulinaryResourceController::class, 'deleteSelectedResources'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/culinary_resources/bulk/delete-all", [AdminCulinaryResourceController::class, 'deleteAllResources'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/culinary_resources/create", [AdminCulinaryResourceController::class, 'viewCreatePage'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/culinary_resources/create", [AdminCulinaryResourceController::class, 'createResource'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/culinary_resources/{id}/update", [AdminCulinaryResourceController::class, 'viewEditPage'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/culinary_resources/{id}/update", [AdminCulinaryResourceController::class, 'updateResource'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/culinary_resources/{id}/delete", [AdminCulinaryResourceController::class, 'deleteResource'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/culinary_resources", [AdminCulinaryResourceController::class, 'viewIndexPage'])->middlewares(AuthMiddleware::class);


// Admin Education Resource Routes
Router::post("/admin/dashboard/education_resources/bulk/delete-selected", [AdminEducationResourceController::class, 'deleteSelectedResources'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/education_resources/bulk/delete-all", [AdminEducationResourceController::class, 'deleteAllResources'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/education_resources/create", [AdminEducationResourceController::class, 'viewCreatePage'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/education_resources/create", [AdminEducationResourceController::class, 'createResource'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/education_resources/{id}/update", [AdminEducationResourceController::class, 'viewEditPage'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/education_resources/{id}/update", [AdminEducationResourceController::class, 'updateResource'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/education_resources/{id}/delete", [AdminEducationResourceController::class, 'deleteResource'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/education_resources", [AdminEducationResourceController::class, 'viewIndexPage'])->middlewares(AuthMiddleware::class);


// Admin Contact Messages Routes
Router::post("/admin/dashboard/contact_messages/bulk/delete-selected", [AdminContactMessageController::class, 'deleteSelectedMessages'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/contact_messages/bulk/delete-all", [AdminContactMessageController::class, 'deleteAllMessages'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/contact_messages/{id}/update", [AdminContactMessageController::class, 'updateMessage'])->middlewares(AuthMiddleware::class);
Router::post("/admin/dashboard/contact_messages/{id}/delete", [AdminContactMessageController::class, 'deleteMessage'])->middlewares(AuthMiddleware::class);
Router::get("/admin/dashboard/contact_messages", [AdminContactMessageController::class, 'viewIndexPage'])->middlewares(AuthMiddleware::class);
