{{-- The start page. It describes a course that is still being built, so unbuilt features are written as plans. --}}
@php
    // The page says Module 1 is open, and links to it, only once it is published.
    $hasModule = \App\Models\CurriculumVersion::hasPublishedModule('M01');
@endphp

<x-layouts.landing title="Learn AI automation">
    @include('landing.header')

    <main id="main" tabindex="-1">
        @include('landing.hero')
        @include('landing.tour')
        @include('landing.demo')
        @include('landing.roadmap')
        @include('landing.projects')
        @include('landing.inside')
        @include('landing.pace')
        @include('landing.answers')
        @include('landing.faq')
        @include('landing.cta')
    </main>

    @include('landing.footer')
</x-layouts.landing>
