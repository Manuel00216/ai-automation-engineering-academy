<?php

/*
 * The content reader, on a copy of the real M01 files. No database.
 */

use App\Content\ContentFolder;
use App\Exceptions\InvalidContent;

const ROWS_FILE = 'content/pilot/fixtures/products.csv';

beforeEach(function () {
    $this->folder = copyContent();
});

afterEach(function () {
    removeContent($this->folder);
});

/**
 * @return list<array<string, mixed>>
 */
function lessonsIn(string $folder): array
{
    return (new ContentFolder)->read($folder)['courses'][0]['modules'][0]['lessons'];
}

/**
 * @return list<string> Empty when the folder reads without a problem.
 */
function problemsIn(string $folder): array
{
    try {
        (new ContentFolder)->read($folder);
    } catch (InvalidContent $e) {
        return $e->problems;
    }

    return [];
}

test('the M01 files read as seven sessions with one required activity each', function () {
    $content = (new ContentFolder)->read($this->folder);
    $lessons = $content['courses'][0]['modules'][0]['lessons'];

    expect($content['version'])->toBe('1.0')
        ->and(array_column($lessons, 'key'))->toBe([
            'M01-S01', 'M01-S02', 'M01-S03', 'M01-S04', 'M01-S05', 'M01-S06', 'M01-S07',
        ])
        ->and(array_column($lessons, 'recommended'))->toBe([
            null, 'M01-S01', 'M01-S02', 'M01-S03', 'M01-S04', 'M01-S05', 'M01-S06',
        ])
        ->and($content['prompts'])->toHaveCount(5)
        ->and($content['projects'])->toHaveCount(1)
        ->and(array_column($content['projects'][0]['files'], 'filename'))
        ->toBe(['products.csv', 'P01-M01-segment.json', 'expected.csv']);

    foreach ($lessons as $lesson) {
        expect($lesson['activities'])->toHaveCount(1)
            ->and($lesson['activities'][0]['required'])->toBeTrue()
            ->and($lesson['activities'][0]['kind'])->toBe($lesson['key'] === 'M01-S05' ? 'setup_choice' : 'standard');
    }
});

test('every session has optional extra help that is free and needs no account', function () {
    foreach (lessonsIn($this->folder) as $lesson) {
        $extra = array_filter($lesson['resources'], fn (array $resource) => $resource['role'] === 'optional');

        expect($extra)->not->toBeEmpty("{$lesson['key']} has no extra help");

        foreach ($extra as $resource) {
            expect($resource['access_label'])->toBe('Free, no account needed')
                ->and($resource['url'])->toStartWith('https://');
        }
    }
});

test('a session without its stable key is refused', function () {
    changeContent($this->folder, 's03.md', "key: M01-S03\n", '');

    expect(problemsIn($this->folder))->toContain('s03.md: key is missing');
});

test('a session without a primary or a fallback source is refused', function (string $role) {
    changeContent($this->folder, 's04.md', "role: {$role}", 'role: optional');

    expect(problemsIn($this->folder))->toContain("M01-S04: activity M01-S04-A1 has no {$role} resource");
})->with(['primary', 'fallback']);

test('a field the reader does not know is refused, such as an answer key', function () {
    changeContent(
        $this->folder,
        'self-check.yaml',
        '  - prompt: Name the trigger and two actions in your segment.',
        "  - answer_key: hidden\n    prompt: Name the trigger and two actions in your segment.",
    );

    expect(problemsIn($this->folder))->toContain('self-check.yaml: prompt 1: unknown field "answer_key"');
});

test('a link that would point nowhere in the app is refused', function () {
    changeContent($this->folder, 's02.md', 'Read [P01](', 'Read [P01](../pilot/P01.md) or [it](');

    expect(problemsIn($this->folder))->toContain('M01-S02: the link ../pilot/P01.md must be a full address');
});

test('every problem is named at once', function () {
    changeContent($this->folder, 's01.md', "key: M01-S01\n", '');
    changeContent($this->folder, 's07.md', 'review_prompt:', 'review_promt:');

    expect(problemsIn($this->folder))
        ->toContain('s01.md: key is missing')
        ->toContain('s07.md: unknown field "review_promt"')
        ->toContain('s07.md: review_prompt is missing');
});

test('the session 4 table shows the same seven rows as the practice file', function () {
    $sections = array_column(lessonsIn($this->folder)[3]['sections'], 'markdown', 'name');

    preg_match_all('/^\|(.+)\|$/m', $sections['Independent build'], $lines);
    $table = array_map(fn (string $line) => array_map(trim(...), explode('|', $line)), $lines[1]);
    array_splice($table, 1, 1); // The line under the headings.

    $rows = array_map(
        fn (string $line) => array_map(
            fn (string $value) => $value === '' ? '*blank*' : $value,
            str_getcsv($line, escape: ''),
        ),
        file(dirname(__DIR__, 2).'/'.ROWS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES),
    );

    expect($rows)->toHaveCount(8)
        ->and($table)->toBe($rows);
});

test('a session that names a practice row links the file with the rows', function () {
    foreach (lessonsIn($this->folder) as $lesson) {
        $text = implode("\n", array_column($lesson['sections'], 'markdown'));

        if (preg_match('/\bC0\d\b/', $text)) {
            expect(str_contains($text, ROWS_FILE))->toBeTrue("{$lesson['key']} names a row but has no link to it");
        }
    }
});
