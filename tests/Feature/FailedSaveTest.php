<?php

use App\Livewire\Enrollment\ChooseStudyDays;
use App\Livewire\Profile\EditStudyPlan;
use App\Livewire\Profile\UpdateName;
use App\Models\User;
use Carbon\CarbonImmutable;
use Livewire\Livewire;

// A save that gets no answer (AC-F3). What happens then is in resources/js/saves.js,
// which these tests do not run. They check what the three forms hand to the browser.
beforeEach(function () {
    $this->travelTo(CarbonImmutable::parse('2027-01-04 08:00', 'Asia/Manila'));
    publishModuleOne();
    $this->learner = User::factory()->create();
});

it('keeps the button usable after a save that fails, and has a message for it', function (string $form) {
    if ($form === 'study plan') {
        enroll($this->learner);
    }

    $page = Livewire::actingAs($this->learner)->test(match ($form) {
        'study days' => ChooseStudyDays::class,
        'study plan' => EditStudyPlan::class,
        'name' => UpdateName::class,
    });

    // The save button of the study plan shows once the choice differs.
    if ($form === 'study plan') {
        $page->call('edit')->set('weekdays', [2]);
    }

    // wire:submit disables the button while saving. With wire:loading.attr on it
    // as well, Livewire puts "disabled" back after a request that fails.
    $page->assertSee('wire:submit="save"', false)
        ->assertDontSee('wire:loading.attr', false)
        ->assertSee('x-data="saveTrouble(', false)
        ->assertSee('That did not work. Nothing was saved.');
})->with(['study days', 'study plan', 'name']);
