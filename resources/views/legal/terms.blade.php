<x-app-layout>
    <section class="fh-category-page max-w-3xl">
        <x-breadcrumb :crumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Terms']]" />
        <div class="fh-category-page__intro">
            <span class="fh-category-page__eyebrow">Legal</span>
            <h1>Terms</h1>
            <p>Our terms page is being prepared. For questions, contact the FanHub+ support team.</p>
        </div>
        <a href="{{ route('contact.create') }}" class="fh-nav__btn fh-nav__btn--primary">Contact support</a>
    </section>
</x-app-layout>
