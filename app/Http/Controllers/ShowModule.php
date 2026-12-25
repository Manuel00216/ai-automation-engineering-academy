<?php

namespace App\Http\Controllers;

use App\Models\CurriculumVersion;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * The public page of a module (SC-G2): the outline of the newest published
 * version. It reads no learner's records and no lesson text (ADR-020).
 */
class ShowModule extends Controller
{
    /** The project a module starts. */
    private const PROJECTS = ['M01' => 'P01'];

    public function __invoke(Request $request, string $module): View
    {
        $version = CurriculumVersion::latestPublished();

        if (! $version) {
            return view('pages.module-closed');
        }

        $module = $version->findModule($module) ?? abort(404);
        $project = self::PROJECTS[$module->key] ?? null;

        return view('pages.module', [
            'module' => $module,
            'lessons' => $module->lessons()->with(['resources', 'recommendedLesson'])->get(),
            'project' => $project ? $version->projects()->with('criteria')->where('key', $project)->first() : null,
            'enrolled' => $request->user()?->enrollments()->exists() ?? false,
        ]);
    }
}
