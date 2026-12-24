<?php

namespace App\Livewire\Concerns;

use App\Learning\StudyCalendar;
use App\Learning\StudyPlanInput;
use App\Models\Lesson;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * The start date and study day controls, and the dates they would give. Used
 * when enrolling and when changing the plan, so both show the same thing.
 */
trait ChoosesStudyDays
{
    public string $startDate = '';

    /** @var array<int, int|string> Ticked boxes send their values as text. */
    public array $weekdays = [];

    /**
     * The checked choice, or why it cannot be used. The pages show this before
     * anything is saved; the actions check it again.
     *
     * @return array{?array{string, list<int>}, ?string}
     */
    protected function choice(): array
    {
        try {
            return [StudyPlanInput::check($this->startDate, $this->weekdays), null];
        } catch (ValidationException $e) {
            return [null, $e->validator->errors()->first()];
        }
    }

    /**
     * Rows for the list of sessions and their dates.
     *
     * @param  Collection<int, Lesson>  $lessons
     * @param  array<int, string>  $dates  Lesson id to date.
     * @param  list<int>  $completed
     * @return list<array{code: string, title: string, date: string, completed: bool}>
     */
    protected function rows(Collection $lessons, array $dates, array $completed = []): array
    {
        return $lessons->values()->map(fn (Lesson $lesson) => [
            'code' => Str::afterLast($lesson->key, '-'),
            'title' => $lesson->title,
            'date' => isset($dates[$lesson->id]) ? StudyCalendar::label($dates[$lesson->id]) : 'No date',
            'completed' => in_array($lesson->id, $completed),
        ])->all();
    }

    /**
     * What saving would give: one study day for each of these sessions.
     *
     * @param  Collection<int, Lesson>  $lessons
     * @param  list<int>  $weekdays
     * @return list<array{code: string, title: string, date: string, completed: bool}>
     */
    protected function preview(Collection $lessons, string $startDate, array $weekdays): array
    {
        $dates = StudyCalendar::dates($startDate, $weekdays, $lessons->count());

        return $this->rows($lessons, $lessons->pluck('id')->combine($dates)->all());
    }
}
