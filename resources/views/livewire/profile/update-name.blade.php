<form wire:submit="save" class="space-y-4">
    <x-field label="Display name" name="name" wire:model="name" maxlength="80" autocomplete="nickname" required />

    <button type="submit" class="btn">Save name</button>

    <x-save-trouble />
</form>
