<?php

namespace App\Http\Controllers;

use App\Learning\LessonText;
use App\Learning\Sessions;
use App\Models\Lesson;
use App\Models\ProjectFile;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

/** Every link the learner's version uses, in session order (SC-L9). */
class ShowResources extends Controller
{
    public function __invoke(Request $request): View
    {
        $version = $request->user()->enrollments()->firstOrFail()->version;
        $lessons = Sessions::of($version)->load(['module', 'resources']);

        return view('pages.resources', [
            'module' => $lessons->first()->module,
            'sessions' => $lessons->map(fn (Lesson $lesson) => [
                'code' => Sessions::code($lesson),
                'title' => $lesson->title,
                'sources' => $lesson->resources->where('role', 'primary')->values(),
                'fallbacks' => $lesson->resources->where('role', 'fallback')->values(),
            ]),
            'extras' => $lessons->flatMap(fn (Lesson $lesson) => $lesson->resources
                ->where('role', 'optional')
                ->map(fn ($resource) => ['code' => Sessions::code($lesson), 'resource' => $resource])),
            'files' => $this->files(
                ProjectFile::query()
                    ->whereRelation('project', 'curriculum_version_id', $version->getKey())
                    ->orderBy('id')
                    ->get(),
                $lessons,
            ),
        ]);
    }

    /**
     * The project files the lesson texts link to, under the names the project
     * gives them. They are in the course's public repository.
     *
     * @param  Collection<int, ProjectFile>  $files
     * @param  Collection<int, Lesson>  $lessons
     * @return Collection<int, object{title: string, url: string, access_label: string}>
     */
    private function files(Collection $files, Collection $lessons): Collection
    {
        $links = $lessons->flatMap(fn (Lesson $lesson) => collect($lesson->sections)
            ->flatMap(fn (array $section) => LessonText::links($section['markdown'])));

        return $files->map(function (ProjectFile $file) use ($links) {
            $url = $links->first(fn (string $link) => str_ends_with($link, '/'.$file->filename));

            return $url ? (object) [
                'title' => "{$file->label} ({$file->filename})",
                'url' => $url,
                'access_label' => 'Free, no account needed',
            ] : null;
        })->filter()->values();
    }
}
