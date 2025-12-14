<?php


class PopulationController
{

    public static function populate()
    {

        /* =======================
         * IMAGE RESOURCES
         * ======================= */
        $resources = [
            'community' => [
                'assets/dummy/community/Baking_Failures.jpg',
                'assets/dummy/community/Best_Spices_for_Curry.jpg',
                'assets/dummy/community/Kitchen_Tools.jpg',
                'assets/dummy/community/Meal_Prep_Ideas.jpg',
                'assets/dummy/community/My_First_Homemade_Pizza.jpg',
            ],
            'culinary_resources' => [
                'assets/dummy/culinary_resources/Essential_Cooking_Methods.jpg',
                'assets/dummy/culinary_resources/Food_Plating_Tips.jpg',
                'assets/dummy/culinary_resources/Knife_Skills_for_Beginners.jpg',
                'assets/dummy/culinary_resources/Sauce_Making_Guide.jpg',
                'assets/dummy/culinary_resources/Spice_Storage_Guide.jpg',
            ],
            'education_resources' => [
                'assets/dummy/education_resources/Food_Safety_Guidelines.jpg',
                'assets/dummy/education_resources/Meal_Planning_101.jpg',
                'assets/dummy/education_resources/Nutrition_Basics.jpg',
                'assets/dummy/education_resources/Reading_Food_Labels.jpg',
                'assets/dummy/education_resources/Vegan_Diet_Explained.jpg',
            ],
            'recipes' => [
                'assets/dummy/recipes/Chocolate_Brownies.jpg',
                'assets/dummy/recipes/Classic_Pancakes.jpg',
                'assets/dummy/recipes/Grilled_Chicken_Salad.jpg',
                'assets/dummy/recipes/Spaghetti_Bolognese.jpg',
                'assets/dummy/recipes/Vegan_Buddha_Bowl.jpg',
            ],
        ];

        /* =======================
         * USERS
         * ======================= */
        $users = [
            ['John', 'Doe', 'john.doe@example.com', 'admin'],
            ['Sarah', 'Miller', 'sarah.miller@example.com', 'user'],
            ['David', 'Lee', 'david.lee@example.com', 'user'],
            ['Emma', 'Wilson', 'emma.wilson@example.com', 'user'],
            ['Michael', 'Brown', 'michael.brown@example.com', 'user'],
        ];

        $createdUsers = [];

        foreach ($users as $u) {
            $user = new User([
                'first_name' => $u[0],
                'last_name'  => $u[1],
                'email'      => $u[2],
                'profile'    => 'assets/images/blank_profile.png',
                'role'       => $u[3],
            ]);

            $user->setPassword('password123');
            $user->setRememberToken('token');
            $user->save();

            $createdUsers[] = $user;
        }

        /* =======================
         * RECIPE CATEGORIES
         * ======================= */
        $categories = [
            ['Breakfast', 'Quick and healthy breakfast recipes'],
            ['Lunch', 'Filling lunch meals'],
            ['Dinner', 'Delicious dinner recipes'],
            ['Desserts', 'Sweet dessert ideas'],
            ['Vegan', 'Plant-based meals'],
        ];

        $createdCategories = [];

        foreach ($categories as $c) {
            $cat = new RecipeCategory([
                'name' => $c[0],
                'description' => $c[1],
            ]);
            $cat->save();
            $createdCategories[] = $cat;
        }

        /* =======================
         * RECIPES (WITH IMAGES)
         * ======================= */
        $recipes = [
            [
                'Classic Pancakes',
                'Fluffy homemade pancakes',
                'Mix flour, milk, eggs and cook on pan.',
                ['breakfast', 'easy'],
                ['vegetarian'],
                'easy',
                '10 minutes',
                '15 minutes',
                120
            ],
            [
                'Grilled Chicken Salad',
                'Healthy grilled chicken salad',
                'Grill chicken and mix with vegetables.',
                ['healthy', 'protein'],
                ['low-carb'],
                'medium',
                '15 minutes',
                '20 minutes',
                85
            ],
            [
                'Spaghetti Bolognese',
                'Classic Italian pasta',
                'Cook pasta and simmer meat sauce.',
                ['pasta', 'italian'],
                ['non-vegetarian'],
                'medium',
                '20 minutes',
                '30 minutes',
                210
            ],
            [
                'Chocolate Brownies',
                'Rich fudgy brownies',
                'Bake cocoa and butter mixture.',
                ['dessert', 'chocolate'],
                ['vegetarian'],
                'easy',
                '15 minutes',
                '25 minutes',
                300
            ],
            [
                'Vegan Buddha Bowl',
                'Healthy vegan bowl',
                'Mix quinoa, chickpeas and veggies.',
                ['vegan', 'healthy'],
                ['vegan', 'gluten-free'],
                'easy',
                '20 minutes',
                '25 minutes',
                95
            ],
        ];

        foreach ($recipes as $i => $r) {
            (new Recipe([
                'category_id' => $createdCategories[$i]->id,
                'title' => $r[0],
                'description' => $r[1],
                'content' => $r[2],
                'image' => $resources['recipes'][$i],
                'tags' => $r[3],
                'dietary_preferences' => $r[4],
                'cooking_difficulty' => $r[5],
                'preparation_time' => $r[6],
                'cook_time' => $r[7],
                'views' => $r[8],
            ]))->save();
        }

        /* =======================
         * COMMUNITY POSTS
         * ======================= */
        $posts = [
            ['My First Homemade Pizza', 'Tried pizza at home', 'Turned out amazing!', ['pizza']],
            ['Best Spices for Curry', 'Favorite spices', 'Cumin and turmeric.', ['spices']],
            ['Kitchen Tools', 'Useful tools', 'Sharp knife matters.', ['tools']],
            ['Meal Prep Ideas', 'Weekly prep', 'Simple meal prep.', ['meal-prep']],
            ['Baking Failures', 'Lessons learned', 'Measure ingredients.', ['baking']],
        ];

        foreach ($posts as $i => $p) {
            (new CommunityPost([
                'user_id' => $createdUsers[$i]->id,
                'title' => $p[0],
                'description' => $p[1],
                'content' => $p[2],
                'image' => $resources['community'][$i],
                'tags' => $p[3],
                'views' => rand(20, 100),
            ]))->save();
        }

        /* =======================
         * CULINARY RESOURCES
         * ======================= */
        $culinary = [
            ['Essential Cooking Methods', 'Cooking basics', 'Boiling and frying', ['basics']],
            ['Food Plating Tips', 'Presentation tips', 'Plating techniques', ['plating']],
            ['Knife Skills for Beginners', 'Knife safety', 'Cut safely', ['knife']],
            ['Sauce Making Guide', 'Classic sauces', 'White sauce basics', ['sauce']],
            ['Spice Storage Guide', 'Keep spices fresh', 'Store properly', ['spices']],
        ];

        foreach ($culinary as $i => $c) {
            (new CulinaryResource([
                'title' => $c[0],
                'description' => $c[1],
                'content' => $c[2],
                'tags' => $c[3],
                'image' => $resources['culinary_resources'][$i],
                'file' => $resources['culinary_resources'][$i],
                'read_time' => '10 minutes',
            ]))->save();
        }

        /* =======================
         * EDUCATION RESOURCES
         * ======================= */
        $education = [
            ['Food Safety Guidelines', 'Safe handling', 'Avoid contamination', ['safety']],
            ['Meal Planning 101', 'Plan meals', 'Save time', ['planning']],
            ['Nutrition Basics', 'Healthy eating', 'Macros explained', ['nutrition']],
            ['Reading Food Labels', 'Understand labels', 'Calories info', ['labels']],
            ['Vegan Diet Explained', 'Plant-based diet', 'Balanced vegan meals', ['vegan']],
        ];

        foreach ($education as $i => $e) {
            (new EducationResource([
                'title' => $e[0],
                'description' => $e[1],
                'content' => $e[2],
                'tags' => $e[3],
                'image' => $resources['education_resources'][$i],
                'file' => $resources['education_resources'][$i],
                'read_time' => '12 minutes',
            ]))->save();
        }

        return json("✅ Dummy data populated with images successfully", 201);
    }
}
