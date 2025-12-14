@extends('layouts.admin_layout')

@section('admin_dashboard_content')

<div class="p-5 min-h-screen ">
    <div class="mb-4">
        <button onclick="history.back()" class="btn btn-sm flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Back
        </button>
    </div>

    <div class="w-fit max-w-full text-sm bg-base-300 rounded px-2 overflow-x-auto ">
        <div class="breadcrumbs text-sm my-0! py-1!">
            <ul>
                <li>
                    <a href="<?= app_url('admin/dashboard/recipes') ?>" class="btn btn-xs btn-ghost">
                        Recipes
                    </a>
                </li>

                <li>
                    <?php if (isset($edit_recipe)): ?>
                        <a href="<?= app_url('admin/dashboard/recipes/' . $edit_recipe->id . '/update') ?>"
                            class="btn btn-xs btn-ghost">
                            <?= $edit_recipe->title ?>
                        </a>
                    <?php else: ?>
                        <a href="#"
                            class="btn btn-xs btn-ghost">
                            Create Recipe
                        </a>
                    <?php endif ?>
                </li>
            </ul>

        </div>
    </div>

    <p class="lg:text-lg font-semibold mt-3">
        <?= isset($edit_recipe) ? 'Edit Recipe' : 'Create Recipe' ?>
    </p>

    <form
        method="POST"
        action="<?= isset($edit_recipe) ? app_url('admin/dashboard/recipes/' . $edit_recipe->id . '/update') :  app_url('admin/dashboard/recipes/create') ?>" x-data="{ submitting: false }"
        @submit="submitting=true" class="w-full flex flex-col" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3 w-full">
            <label for="image" class="mb-2 block text-sm font-medium">Image</label>
            <input type="file" id="image" name="image" value="<?= session_old_form('image',  isset($edit_recipe) ? $edit_recipe->image : null) ?>" class="file-input min-w-full" placeholder="Optional image path">
        </div>

        <?php if (isset($edit_recipe)): ?>
            <?php if ($edit_recipe->image): ?>
                <img src="<?= app_url($edit_recipe->image) ?>" class="w-full h-40 object-cover rounded mb-3" alt="<?= $edit_recipe->title ?>">
            <?php endif; ?>

            <div class="w-full mb-5 flex justify-between items-center">
                <div>
                    <input class="checkbox checkbox-xs" type="checkbox" id="remove_image" name="remove_image">
                    <label class="text-xs" for="remove_image">Remove Image
                    </label>
                </div>
            </div>
        <?php endif ?>

        <div class="mb-3 w-full">
            <label for="title" class="mb-2 block text-sm font-medium">Title</label>
            <input type="text" id="title" name="title" value="<?= session_old_form('title',  isset($edit_recipe) ?  $edit_recipe->title : null) ?>" required class="input min-w-full" placeholder="Recipe title">
        </div>

        <div class="mb-3 w-full">
            <label for="tags" class="mb-2 block text-sm font-medium">Tags (Comma Separated)</label>
            <input type="text" id="tags" name="tags" value="<?= session_old_form('tags',  isset($edit_recipe) ?  implode(',', $edit_recipe->tags ?? []) : null) ?>" class="input min-w-full" placeholder="Recipe Tags">
        </div>

        <div class="mb-3 w-full">
            <label for="category_id" class="mb-2 block text-sm font-medium">Category</label>
            <select name="category_id" class="select min-w-full border-base-300">
                <option value="" selected>Select Category</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category->id ?>" <?= isset($edit_recipe) ? ($edit_recipe->category_id == $category->id ? 'selected' : '') : '' ?>>
                        <?= $category->name ?>
                    </option>
                <?php endforeach ?>
            </select>
        </div>

        <div class="mb-3 w-full">
            <label for="dietary_preferences" class="mb-2 block text-sm font-medium">Dietary Preferences (Comma Separated)</label>

            <input
                list="dietary-preference-options"
                type="text"
                id="dietary_preferences"
                name="dietary_preferences"
                value="<?= session_old_form('dietary_preferences', isset($edit_recipe) ? implode(',', $edit_recipe->dietary_preferences ?? []) : '') ?>"
                class="input min-w-full"
                placeholder="e.g. Vegan, Gluten-Free">

            <datalist id="dietary-preference-options">
                <option value="Vegetarian"></option>
                <option value="Vegan"></option>
                <option value="Gluten-Free"></option>
                <option value="Dairy-Free"></option>
                <option value="Nut-Free"></option>
                <option value="Halal"></option>
                <option value="Kosher"></option>
                <option value="Low-Carb"></option>
                <option value="Keto"></option>
                <option value="Paleo"></option>
                <option value="Low-Sodium"></option>
                <option value="Sugar-Free"></option>
            </datalist>
        </div>


        <div class="mb-3 w-full">
            <label for="cooking_difficulty" class="mb-2 block text-sm font-medium">Cooking Difficulty</label>
            <select name="cooking_difficulty" class="select min-w-full border-base-300" required>
                <option disabled selected>Select Level</option>
                <option value="easy" <?= isset($edit_recipe) ? ($edit_recipe->cooking_difficulty == 'easy' ? 'selected' : '') : '' ?>>Easy</option>
                <option value="medium" <?= isset($edit_recipe) ? ($edit_recipe->cooking_difficulty == 'medium' ? 'selected' : '') : '' ?>>Medium</option>
                <option value="hard" <?= isset($edit_recipe) ? ($edit_recipe->cooking_difficulty == 'hard' ? 'selected' : '') : '' ?>>Hard</option>
            </select>
        </div>

        <div class="mb-3 w-full">
            <label for="preparation_time" class="mb-2 block text-sm font-medium">Preparation Time</label>
            <input type="text" id="preparation_time" name="preparation_time" value="<?= session_old_form('preparation_time',  isset($edit_recipe) ?  $edit_recipe->preparation_time : '') ?>" required class="input min-w-full" placeholder="E.g. 15m">
        </div>

        <div class="mb-3 w-full">
            <label for="cook_time" class="mb-2 block text-sm font-medium">Cook Time</label>
            <input type="text" id="cook_time" name="cook_time" value="<?= session_old_form('cook_time',  isset($edit_recipe) ?  $edit_recipe->cook_time : '') ?>" required class="input min-w-full" placeholder="E.g. 30m">
        </div>

        <div class="mb-3 w-full">
            <label for="description" class="mb-2 block text-sm font-medium">Description</label>
            <textarea id="description" name="description" rows="3" required class="textarea min-w-full resize-y!" placeholder="Recipe description"><?= session_old_form('description', isset($edit_recipe) ?  $edit_recipe->description : null) ?></textarea>
        </div>

        <div class="mb-3 w-full">
            <label for="content" class="mb-2 block text-sm font-medium">Content</label>

            <div x-data="quillSetUpData()" class="">
                <div x-ref="editor" class="bg-base-200"></div>
                <textarea class="hidden" name="content" x-ref="input">
                    <?= session_old_form('content', isset($edit_recipe) ?  $edit_recipe->content : null) ?>
                </textarea>
            </div>
        </div>

        <?php if (session_flash_exist('validation_errors')): ?>
            <div class="w-full mt-32 alert alert-error px-2! py-1.5!">
                <ul class="m-0 p-0">
                    <?php foreach (session_flash("validation_errors") as $key => $value): ?>
                        <li class="text-xs"><?= ucfirst($key) ?>: <?= $value ?></li>
                    <?php endforeach ?>
                </ul>
            </div>
        <?php endif ?>

        <button type="submit" class="w-fit mt-32 btn btn-primary" :disabled="submitting">
            <span x-show="submitting" class="loading loading-spinner loading-sm mr-2"></span>
            <span x-show="submitting">Submitting</span>
            <span x-show="!submitting">
                <?= isset($edit_recipe) ? 'Edit Recipe' : 'Create Recipe' ?>
            </span>
        </button>
    </form>

</div>


@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/gh/scrapooo/quill-resize-module@1.0.2/dist/quill-resize-module.js"></script>

<script>
    const colorPalette = [

        // GREEN
        'HoneyDew', 'PaleGreen', 'LightGreen', 'Lime', 'LimeGreen', 'MediumSeaGreen', 'SeaGreen', 'ForestGreen',
        'Green', 'DarkGreen', 'Olive', 'OliveDrab', 'YellowGreen',

        // RED / PINK
        'MistyRose', 'LightCoral', 'Salmon', 'DarkSalmon', 'Red', 'FireBrick', 'Crimson', 'Pink', 'HotPink',
        'DeepPink', 'Fuchsia', 'Magenta',

        // BLUE / CYAN
        'LightCyan', 'PaleTurquoise', 'Cyan', 'Aqua', 'Aquamarine', 'Turquoise', 'MediumTurquoise', 'DarkTurquoise',
        'LightBlue', 'SkyBlue', 'DeepSkyBlue', 'DodgerBlue', 'CornflowerBlue', 'RoyalBlue', 'Blue', 'MediumBlue',
        'DarkBlue', 'Navy', 'MidnightBlue',

        // PURPLE / VIOLET
        'Lavender', 'Thistle', 'Plum', 'Orchid', 'Violet', 'MediumOrchid', 'DarkOrchid', 'Purple', 'RebeccaPurple',
        'DarkViolet', 'MediumPurple', 'SlateBlue', 'MediumSlateBlue',

        // YELLOW / ORANGE / BROWN
        'LightYellow', 'LemonChiffon', 'LightGoldenRodYellow', 'PapayaWhip', 'Moccasin', 'PeachPuff',
        'PaleGoldenRod', 'Khaki', 'DarkKhaki', 'Yellow', 'Gold', 'GoldenRod', 'Orange', 'DarkOrange', 'OrangeRed',
        'Peru', 'Chocolate', 'SandyBrown', 'BurlyWood', 'Tan', 'RosyBrown', 'Salmon', 'Sienna',

        // NEUTRALS / BLACK / WHITE / GRAY
        'Snow', 'White', 'WhiteSmoke', 'Gainsboro', 'LightGray', 'Silver', 'DarkGray', 'Gray', 'DimGray', 'Black'
    ];

    document.addEventListener("alpine:init", () => {
        Quill.register("modules/resize", window.QuillResizeModule);
    });


    function quillSetUpData() {
        return {
            init() {
                console.log("lee");
                const toolbar = [
                    [{
                        'font': []
                    }],
                    [{
                        'size': ['small', false, 'large', 'huge']
                    }],
                    ['bold', 'italic', 'underline', 'strike', 'code'],
                    [{
                        'color': colorPalette
                    }, {
                        'background': colorPalette
                    }],
                    [{
                        'script': 'sub'
                    }, {
                        'script': 'super'
                    }],
                    [{
                        'header': 1
                    }, {
                        'header': 2
                    }, 'blockquote', 'code-block'],
                    [{
                        'list': 'ordered'
                    }, {
                        'list': 'bullet'
                    }, {
                        'indent': '-1'
                    }, {
                        'indent': '+1'
                    }],
                    ['direction', {
                        'align': []
                    }],
                    ['link', 'image', 'video'],
                    ['clean']
                ];

                let initial = (this.$refs.input.value || '').trim();

                let editor = new Quill(this.$refs.editor, {
                    theme: 'snow',
                    placeholder: 'Write something...',
                    modules: {
                        toolbar: {
                            container: toolbar,
                            handlers: {
                                image: function() {
                                    const input = document.createElement('input');
                                    input.setAttribute('type', 'file');
                                    input.setAttribute('accept', 'image/*');
                                    input.click();

                                    input.onchange = () => {
                                        const file = input.files[0];
                                        if (file) {
                                            if (file.size > 200 * 1024) {
                                                alert(
                                                    "Image is too large. Maximum allowed size is 200 KB."
                                                );
                                                return;
                                            }

                                            const reader = new FileReader();
                                            reader.onload = (e) => {
                                                const range = editor.getSelection(true);
                                                editor.insertEmbed(range.index, 'image', e.target
                                                    .result, 'user');
                                                editor.setSelection(range.index + 1, 0);
                                            };
                                            reader.readAsDataURL(file);
                                        }
                                    };
                                }

                            }
                        },
                        resize: {
                            parchment: Quill.import('parchment'),
                            displayStyles: {
                                backgroundColor: 'black',
                                border: 'none',
                                color: 'white'
                            }
                        }
                    },
                    formats: [
                        'size', 'bold', 'italic', 'underline', 'color', 'list', 'link', 'image',
                        'video', 'background', 'script', 'header', 'blockquote', 'code-block', 'code',
                        'direction',
                        'align', 'font', 'strike', 'indent'
                    ]
                });

                // Set initial content
                editor.root.innerHTML = initial;

                if (initial.length === 0) {
                    editor.setSelection(0, 0);
                }

                editor.on('text-change', () => {
                    this.$refs.input.value = editor.root.innerHTML.trim();
                });
            }
        }
    }
</script>
@endpush