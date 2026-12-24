@props(['eyebrow', 'title', 'sub' => null])

<div class="mx-auto mb-9 max-w-2xl text-center">
    <p class="mb-2.5 text-[13px] font-extrabold uppercase tracking-[0.12em] text-brand">{{ $eyebrow }}</p>
    <h2 class="text-[clamp(28px,3.8vw,44px)] font-extrabold leading-tight tracking-tight">{{ $title }}</h2>
    @if ($sub)
        <p class="mt-3 text-lg text-muted">{{ $sub }}</p>
    @endif
</div>
