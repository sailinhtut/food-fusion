@extends('layouts.web_layout')

@section('web_layout_content')

@component('web_navbar')@endcomponent

<div class="p-3 lg:p-7 max-w-4xl mx-auto">
    <p class="text-xl md:text-2xl font-semibold mb-4">Privacy Policy</p>
    <div class="prose !text-justify w-full overflow-scroll">
        <p>Last updated: September 21, 2025</p>
        <p><br></p>
        <p>At <strong><?= config('app.name') ?></strong>, we highly value your privacy and are committed to protecting your personal information. This Privacy Policy explains how we collect, use, and safeguard your data when you interact with our website, products, and services.</p>
        <p><br></p>
        <p><strong>1. Information We Collect</strong></p>
        <p> We may collect the following types of information:</p>
        <ol>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Personal details such as name, email address, phone number, and billing information.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Account information including login credentials and preferences.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Usage data such as pages visited, products viewed, and interactions with our services.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Technical information like IP address, browser type, and device identifiers.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><br></li>
        </ol>
        <p><strong>2. How We Use Your Information</strong></p>
        <p> The information we collect may be used to:</p>
        <ol>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Process and fulfill orders efficiently.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Enhance our products, services, and website experience.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Send important updates, promotional offers, or service-related communications.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span>Ensure the security and integrity of our platform.</li>
            <li data-list="bullet"><span class="ql-ui" contenteditable="false"></span><br></li>
        </ol>
        <p><strong>3. Sharing of Information</strong></p>
        <p> We do not sell or rent your personal information. We may share data with trusted third-party partners who assist in operating our website, processing payments, delivering products, or providing customer support. These partners are contractually obligated to protect your data.</p>
        <p><br></p>
        <p><strong>4. Data Protection</strong></p>
        <p> We implement industry-standard security measures to protect your information from unauthorized access, disclosure, or misuse. While we strive to ensure data protection, no method of transmission over the internet is 100% secure.</p>
        <p><br></p>
        <p><strong>5. Cookies & Tracking</strong></p>
        <p> Our website uses cookies and similar technologies to enhance your browsing experience, analyze traffic, and personalize content. You can manage your cookie preferences through your browser settings.</p>
        <p><br></p>
        <p><strong>6. Your Rights</strong></p>
        <p> You have the right to access, correct, or delete your personal information at any time. You may also opt out of receiving promotional emails by following the unsubscribe link included in our messages.</p>
        <p><br></p>
        <p><strong>7. Changes to This Policy</strong></p>
        <p> We may update this Privacy Policy periodically to reflect changes in our practices or legal requirements. Updates will be posted on this page with a revised date.</p>
        <p><br></p>
        <p><strong>8. Contact Us</strong></p>
        <p> For questions or concerns regarding this Privacy Policy, please contact us at:</p>
        <p><br></p>
        <p><strong><?= config('app.name') ?></strong></p>
        <p> Email: <?= config('app.site_support_email') ?></p>
        <p> Phone: <?= config('app.site_phone_1') ?>, <?= config('app.site_phone_2') ?></p>
    </div>
</div>

@component('web_footer')@endcomponent

@endsection