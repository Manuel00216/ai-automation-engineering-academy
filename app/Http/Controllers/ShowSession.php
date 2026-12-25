<?php

namespace App\Http\Controllers;

use App\Learning\LessonText;
use App\Learning\ModuleProgress;
use App\Learning\Sessions;
use App\Models\Lesson;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** The session page (SC-L4). */
class ShowSession extends Controller
{
    public function __invoke(Request $request, string $lesson): View
    {
        $enrollment = $request->user()->enrollments()->firstOrFail();

        // Only the learner's own version is searched, so a session of another
        // version is "not found" like any other wrong address.
        $lesson = Sessions::find($enrollment->version, $lesson) ?? abort(404);

        $sessions = collect(ModuleProgress::for($enrollment)->sessions)->keyBy('id');
        $session = $sessions[$lesson->id];

        $before = $lesson->recommendedLesson;
        $module = $lesson->module;
        $resources = $lesson->resources;

        return view('pages.session', [
            'lesson' => $lesson,
            'module' => $module,
            'session' => $session,
            'number' => $module->lessons->search(fn (Lesson $other) => $other->is($lesson)) + 1,
            'count' => $module->lessons->count(),
            'before' => $before ? [
                'code' => Sessions::code($before),
                'key' => Str::lower($before->key),
                'completed' => $sessions[$before->id]['state'] === ModuleProgress::COMPLETED,
            ] : null,
            'completed' => $session['state'] === ModuleProgress::COMPLETED,
            'sources' => $resources->where('role', 'primary')->values(),
            'fallbacks' => $resources->where('role', 'fallback')->values(),
            'extras' => $resources->where('role', 'optional')->values(),
            'sections' => collect($lesson->sections)->map(fn (array $section) => [
                'id' => 'part-'.Str::slug($section['name']),
                'name' => $section['name'],
                'html' => LessonText::html($section['markdown']),
            ])->all(),
            'placeKey' => "academy:place:{$request->user()->browserKey()}:{$lesson->key}",
        ]);
    }
}
