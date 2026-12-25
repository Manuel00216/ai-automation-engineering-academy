@props(['done', 'total'])

{{-- One piece for each required session. The words beside it say the same thing. --}}
<div {{ $attributes->class('flex gap-1.5') }} aria-hidden="true">
    @for ($piece = 1; $piece <= $total; $piece++)
        <span @class(['h-3 flex-1 rounded-full', 'bg-brand' => $piece <= $done, 'bg-line' => $piece > $done])></span>
    @endfor
</div>
