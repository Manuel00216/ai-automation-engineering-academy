<?php

namespace App\Livewire\Profile;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class UpdateName extends Component
{
    #[Validate('required|string|max:80', as: 'display name')]
    public string $name = '';

    public function mount(): void
    {
        $this->name = Auth::user()->name;
    }

    public function save(): void
    {
        // The account is always the signed-in one; the request never names it.
        abort_unless(Auth::check(), 403);

        $this->validate();

        Auth::user()->update(['name' => $this->name]);

        session()->flash('status', 'name-updated');
        $this->redirectRoute('profile');
    }

    public function render()
    {
        return view('livewire.profile.update-name');
    }
}
