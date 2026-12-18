@props(['label', 'name', 'type' => 'text', 'hint' => null, 'bag' => 'default'])

@php($error = $errors->getBag($bag)->first($name))

<div>
    <label for="{{ $name }}" class="block font-medium">{{ $label }}</label>

    @if ($hint)
        <p id="{{ $name }}-hint" class="text-sm text-slate-600">{{ $hint }}</p>
    @endif

    <input
        id="{{ $name }}"
        name="{{ $name }}"
        type="{{ $type }}"
        {{ $attributes->class(['mt-1 block min-h-11 w-full rounded-md border bg-white px-3 py-2', 'border-red-700' => $error, 'border-slate-400' => ! $error]) }}
        @if ($error) aria-invalid="true" aria-describedby="{{ $name }}-error" @elseif ($hint) aria-describedby="{{ $name }}-hint" @endif
    >

    @if ($error)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $error }}</p>
    @endif
</div>
