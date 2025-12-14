<footer class="bg-base-200 border-t border-base-300">
    <div class="pt-10 pb-10 px-6 lg:px-20 md:flex md:justify-between md:items-start gap-10">

        <div class="mb-6 md:mb-0 md:w-1/3">
            <img src="<?= app_url('assets/images/app_logo.png') ?>" alt="<?= config('app.name') ?>" class="size-32">
            <p class="text-xl font-semibold mb-3"><?= config('app.name') ?></p>
            <p class="text-sm">
                <?= config('app.description') ?>
            </p>
        </div>

        <!-- Quick Links -->
        <div class="mb-6 md:mb-0 md:w-1/3">
            <p class=" text-lg font-semibold mb-3">Quick Links</p>
            <ul class="space-y-2 p-0">
                <li><a href="<?= app_url('/') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">Home</a>
                </li>
                <li><a href="<?= app_url('recipes') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">Recipe Collection</a>
                </li>
                <li><a href="<?= app_url('culinary_resources') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">Culinary Resources</a>
                </li>
                <li><a href="<?= app_url('education_resources') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">Education Resources</a>
                </li>
                <li><a href="<?= app_url('about') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">About
                        Us</a></li>
                <li><a href="<?= app_url('contact') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">Contact</a>
                </li>
                <li><a href="<?= app_url('privacy') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">Privacy
                        Policy</a></li>
                <li><a href="<?= app_url('terms') ?>"
                        class="hover:text-primary hover:underline hover:underline-offset-5 transition-colors">Terms &
                        Conditions</a></li>
            </ul>
        </div>

        <!-- Contact Info -->
        <div class="md:w-1/3">
            <p class="text-lg font-semibold mb-3">Contact Us</p>
            <ul class="space-y-2  text-sm p-0">
                <li>
                    <div class="tooltip" data-tip="View On Map">
                        <a target="_blank" href="<?= config('app.site_map_location_link') ?>" class="hover:text-primary"><i
                                class="bi bi-geo-alt-fill"></i>
                            <?= config('app.site_address') ?>
                        </a>
                    </div>
                </li>
                <li>
                    <span class="tooltip" data-tip="Call Phone 1">
                        <a target="_blank" href="tel:+959252203838" class="hover:text-primary">
                            <i class="bi bi-telephone-fill"></i>
                            <?= config('app.site_phone_1') ?>
                        </a>
                        </sp>
                        <span class="tooltip" data-tip="Call Phone 2">
                            <a target="_blank" href="tel:+959252203838" class="hover:text-primary">
                                <i class="bi bi-telephone-fill"></i>
                                <?= config('app.site_phone_2') ?>
                            </a>
                        </span>
                </li>
                <li>
                    <div class="tooltip" data-tip="Send Mail Now">
                        <a target="_blank" href="mailto:<?= config('app.site_support_email') ?>" class="hover:text-primary"><i
                                class="bi bi-envelope-at-fill"></i>
                            <?= config('app.site_support_email') ?></a>
                    </div>
                </li>
            </ul>

            <div class="flex gap-3 mt-4">
                <a href="#" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/facebook_svg.svg') ?>" alt="Facebook"
                        class="size-5">
                </a>

                <a href="#" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/x_svg.svg') ?>" alt="Twitter" class="size-5">
                </a>

                <a href="#" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/linkedin_svg.svg') ?>" alt="LinkedIn"
                        class="size-5">
                </a>

                <a href="#" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/whatsapp_svg.svg') ?>" alt="WhatsApp"
                        class="size-5">
                </a>

                <a href="#" target="_blank">
                    <img src="<?= app_url('assets/images/social_images/telegram_svg.svg') ?>" alt="Telegram"
                        class="size-5">
                </a>
            </div>

        </div>
    </div>

    <div class="border-t border-base-300 "></div>

    <div class="py-2 text-center text-sm px-2">
        &copy; <?= date('Y') ?> <?= config('app.name') ?>. All rights reserved.
    </div>
</footer>