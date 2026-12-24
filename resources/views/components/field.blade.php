@props(['label', 'name', 'type' => 'text', 'hint' => null, 'bag' => 'default'])

@php($error = $errors->getBag($bag)->first($name))

<div>
    <label for="{{ $name }}" class="block text-[15px] font-bold">{{ $label }}</label>

    @if ($hint)
        <p id="{{ $name }}-hint" class="text-sm text-muted">{{ $hint }}</p>
    @endif

    <div class="relative mt-1.5" @if ($type === 'password') x-data="{ show: false }" @endif>
        <input
            id="{{ $name }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($type === 'password') :type="show ? 'text' : 'password'" @endif
            {{ $attributes->class(['block min-h-12.5 w-full rounded-xl border bg-white px-3.5 py-2', 'pr-14' => $type === 'password', 'border-red-700' => $error, 'border-[#7e7aa3]' => ! $error]) }}
            @if ($error) aria-invalid="true" aria-describedby="{{ $name }}-error" @elseif ($hint) aria-describedby="{{ $name }}-hint" @endif
        >

        @if ($type === 'password')
            {{-- Hidden until the script runs, so it never shows as a button that does nothing. --}}
            <button type="button" x-cloak @click="show = ! show" :aria-pressed="show.toString()" aria-pressed="false" aria-label="Show password" title="Show password"
                    class="absolute right-1 top-1/2 flex size-11 -translate-y-1/2 cursor-pointer items-center justify-center rounded-lg text-muted">
                <x-icon name="eye" size="22" x-show="! show" />
                <x-icon name="eye-off" size="22" x-show="show" />
            </button>
        @endif
    </div>

    @if ($error)
        <p id="{{ $name }}-error" class="mt-1 text-sm text-red-700">{{ $error }}</p>
    @endif
</div>
