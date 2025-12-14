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
                    <a href="<?= app_url('admin/dashboard/education_resources') ?>" class="btn btn-xs btn-ghost">
                        Resources
                    </a>
                </li>

                <li>
                    <?php if (isset($edit_resource)): ?>
                        <a href="<?= app_url('admin/dashboard/education_resources/' . $edit_resource->id . '/update') ?>"
                            class="btn btn-xs btn-ghost">
                            <?= $edit_resource->title ?>
                        </a>
                    <?php else: ?>
                        <a href="#"
                            class="btn btn-xs btn-ghost">
                            Create Resource
                        </a>
                    <?php endif ?>
                </li>
            </ul>

        </div>
    </div>

    <p class="lg:text-lg font-semibold mt-3">
        <?= isset($edit_resource) ? 'Edit Resource' : 'Create Resource' ?>
    </p>

    <form
        method="POST"
        action="<?= isset($edit_resource) ? app_url('admin/dashboard/education_resources/' . $edit_resource->id . '/update') :  app_url('admin/dashboard/education_resources/create') ?>" x-data="{ submitting: false }"
        @submit="submitting=true" class="w-full flex flex-col" enctype="multipart/form-data">
        <?= csrf_field() ?>

        <div class="mb-3 w-full">
            <label for="image" class="mb-2 block text-sm font-medium">Image</label>
            <input type="file" id="image" name="image" value="<?= session_old_form('image',  isset($edit_resource) ? $edit_resource->image : null) ?>" class="file-input min-w-full" placeholder="Optional image path">
        </div>

        <?php if (isset($edit_resource)): ?>
            <?php if ($edit_resource->image): ?>
                <img src="<?= app_url($edit_resource->image) ?>" class="w-full h-40 object-cover rounded mb-3" alt="<?= $edit_resource->title ?>">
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
            <label for="file" class="mb-2 block text-sm font-medium">Resource File</label>
            <input type="file" id="file" name="file" value="<?= session_old_form('file',  isset($edit_resource) ? $edit_resource->file : null) ?>" class="file-input min-w-full" placeholder="Optional file path">
        </div>

        <?php if (isset($edit_resource)): ?>
            <?php if ($edit_resource->file): ?>
                <a class="btn btn-sm" href="<?= app_url($resource->file ?? 'assets/images/app_logo.png') ?>"
                    target="_blank"><?= app_url($resource->file ?? 'assets/images/app_logo.png') ?></a>
            <?php endif; ?>

            <div class="w-full mb-5 flex justify-between items-center">
                <div>
                    <input class="checkbox checkbox-xs" type="checkbox" id="remove_file" name="remove_file">
                    <label class="text-xs" for="remove_file">Remove File
                    </label>
                </div>
            </div>
        <?php endif ?>

        <div class="mb-3 w-full">
            <label for="title" class="mb-2 block text-sm font-medium">Title</label>
            <input type="text" id="title" name="title" value="<?= session_old_form('title',  isset($edit_resource) ?  $edit_resource->title : null) ?>" required class="input min-w-full" placeholder="Resource title">
        </div>

        <div class="mb-3 w-full">
            <label for="tags" class="mb-2 block text-sm font-medium">Tags (Comma Separated)</label>
            <input type="text" id="tags" name="tags" value="<?= session_old_form('tags',  isset($edit_resource) ?  implode(',', $edit_resource->tags ?? []) : null) ?>" class="input min-w-full" placeholder="Resource Tags">
        </div>

        <div class="mb-3 w-full">
            <label for="read_time" class="mb-2 block text-sm font-medium">Read Time</label>
            <input type="text" id="read_time" name="read_time" value="<?= session_old_form('read_time',  isset($edit_resource) ?  $edit_resource->read_time : '') ?>" required class="input min-w-full" placeholder="E.g. 30m">
        </div>

        <div class="mb-3 w-full">
            <label for="description" class="mb-2 block text-sm font-medium">Description</label>
            <textarea id="description" name="description" rows="3" required class="textarea min-w-full resize-y!" placeholder="Resource description"><?= session_old_form('description', isset($edit_resource) ?  $edit_resource->description : null) ?></textarea>
        </div>

        <div class="mb-3 w-full">
            <label for="content" class="mb-2 block text-sm font-medium">Content</label>

            <div x-data="quillSetUpData()" class="">
                <div x-ref="editor" class="bg-base-200"></div>
                <textarea class="hidden" name="content" x-ref="input">
                    <?= session_old_form('content', isset($edit_resource) ?  $edit_resource->content : null) ?>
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
                <?= isset($edit_resource) ? 'Edit Resource' : 'Create Resource' ?>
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