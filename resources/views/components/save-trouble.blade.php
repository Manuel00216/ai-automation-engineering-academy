{{-- A save that never got an answer (resources/js/saves.js). The box stays, so that new words
     in it are read out. A button with wire:submit needs no wire:loading.attr: Livewire already
     disables it while saving, and with both it stays disabled after a save that fails. --}}
<div x-data="saveTrouble(@js(route('login', absolute: false)))" role="alert">
    <div x-cloak x-show="trouble" class="mt-4 rounded-[14px] border border-red-300 bg-red-50 px-4 py-3 text-red-800">
        <p class="font-bold">That did not work. Nothing was saved.</p>
        <p x-show="trouble === 'offline'">Check your internet connection, then try again.</p>
        <p x-show="trouble === 'failed'">Something went wrong. Try again.</p>
        <p x-show="trouble === 'signed-out'">Your sign-in has ended. Sign in again.</p>
        <button type="button" class="btn mt-2" x-show="trouble === 'signed-out'" @click="window.location.reload()">Sign in again</button>
    </div>
</div>
