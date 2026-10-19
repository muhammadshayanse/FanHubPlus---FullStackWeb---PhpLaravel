<x-app-layout>
    <section class="fh-category-page max-w-3xl">
        <x-breadcrumb :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Privacy Policy']]" />
        <div class="fh-category-page__intro">
            <span class="fh-category-page__eyebrow">Legal</span>
            <h1>Privacy Policy</h1>
            <p>This policy page is being prepared. For privacy questions, contact the FanHub+ support team.</p>
        </div>
        <a href="{{ route('contact.create') }}" class="fh-nav__btn fh-nav__btn--primary">Contact support</a>
    </section>
</x-app-layout>
