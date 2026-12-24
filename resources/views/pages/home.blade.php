@php
    $enrollment = auth()->user()->enrollments()->first();
    $next = \App\Learning\Sessions::unfinished($enrollment)->first();
    $date = $next ? (\App\Learning\Sessions::plannedDates($enrollment)[$next->id] ?? null) : null;
@endphp

<x-layouts.app title="Home">
    <h1 class="text-3xl font-extrabold">Welcome, {{ auth()->user()->name }}</h1>

    <div role="status">
        @if (session('status') === 'study-plan-saved')
            <p class="mt-4 rounded-xl border border-green-700 bg-green-50 px-4 py-3">Your study plan is saved.</p>
        @elseif (session('status') === 'study-plan-changed')
            <p class="mt-4 rounded-xl border border-green-700 bg-green-50 px-4 py-3">Your new dates are saved.</p>
        @endif
    </div>

    @if ($date)
        <p class="mt-4">Your next session, {{ \Illuminate\Support\Str::afterLast($next->key, '-') }}, is planned for {{ \App\Learning\StudyCalendar::fullLabel($date) }}.</p>
    @endif

    <p class="mt-4 text-muted">The lesson pages and your progress are not built yet.</p>
    <a href="{{ route('profile') }}" class="btn-quiet mt-4">See your study plan</a>
</x-layouts.app>
