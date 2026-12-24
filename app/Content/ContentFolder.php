<?php

namespace App\Content;

use App\Exceptions\InvalidContent;
use Symfony\Component\Yaml\Exception\ParseException;
use Symfony\Component\Yaml\Yaml;

/**
 * Reads one content folder (docs/DATA-MODEL.md, "Content files") and checks
 * it. Every problem is collected and named. A field this class does not know is
 * a problem too, so a typo or a hidden scoring key cannot slip in (AC-K4).
 *
 * The result has the same shape as CurriculumSnapshot, so that the files and the
 * database can be compared.
 */
class ContentFolder
{
    private const ROLES = ['primary', 'fallback', 'optional'];

    private const KINDS = ['standard', 'setup_choice'];

    private const CHECK_TYPES = ['machine', 'self', 'partly_machine'];

    private string $path = '';

    /** @var list<string> */
    private array $problems = [];

    /**
     * @return array<string, mixed>
     *
     * @throws InvalidContent
     */
    public function read(string $path): array
    {
        $this->path = rtrim($path, '/\\');
        $this->problems = [];

        if (! is_dir($this->path)) {
            throw new InvalidContent(["{$path}: there is no such folder"]);
        }

        $module = $this->fields(
            $this->yaml('module.yaml'),
            'module.yaml',
            ['program', 'version', 'course', 'module', 'sessions'],
        );

        [$program, $course, $unit] = array_map(function (string $name) use ($module) {
            $data = $this->fields($module[$name], "module.yaml: {$name}", ['key', 'title']);

            return [
                'key' => $this->text($data['key'], "module.yaml: {$name}.key", 40),
                'title' => $this->text($data['title'], "module.yaml: {$name}.title"),
            ];
        }, ['program', 'course', 'module']);

        $version = $module['version'];

        // An unquoted 1.10 would be read as the number 1.1.
        if ($version !== null && ! is_string($version)) {
            $this->problems[] = 'module.yaml: write the version number in quotes, for example "1.0"';
        }

        $number = $this->text($version, 'module.yaml: version', 20);
        $lessons = $this->lessons($module['sessions']);
        $projects = $this->projects();
        $prompts = $this->prompts(array_column($lessons, 'key'));

        if ($this->problems !== []) {
            throw new InvalidContent($this->problems);
        }

        return [
            'program' => $program,
            'version' => $number,
            'courses' => [[
                ...$course,
                'position' => 1,
                'modules' => [[...$unit, 'position' => 1, 'lessons' => $lessons]],
            ]],
            'projects' => $projects,
            'prompts' => $prompts,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function lessons(mixed $sessions): array
    {
        $lessons = [];

        foreach ($this->items($sessions, 'module.yaml: sessions') as $index => $filename) {
            if (! is_string($filename) || ! preg_match('/^[\w-]+\.md$/', $filename)) {
                $this->problems[] = 'module.yaml: sessions must be a list of .md file names';

                continue;
            }

            $lessons[] = $this->lesson($filename, $index + 1, array_column($lessons, 'key'));
        }

        return $lessons;
    }

    /**
     * @param  list<string>  $earlier  Keys of the sessions before this one.
     * @return array<string, mixed>
     */
    private function lesson(string $filename, int $position, array $earlier): array
    {
        $text = $this->file($filename);

        if (! preg_match('/\A---\n(.*?)\n---\n(.*)\z/s', $text, $parts)) {
            if ($text !== '') {
                $this->problems[] = "{$filename}: must start with a header between two --- lines";
            }

            $parts = ['', '', ''];
        }

        $header = $this->fields(
            $this->parse($parts[1], $filename),
            $filename,
            ['key', 'title', 'outcome', 'minutes', 'resources', 'checklist', 'review_prompt'],
            ['recommended', 'kind'],
        );

        $key = $this->text($header['key'], "{$filename}: key", 40);
        $name = $key !== '' ? $key : $filename;

        if (in_array($key, $earlier, true)) {
            $this->problems[] = "{$filename}: the key {$key} is used twice";
        }

        if ($header['recommended'] !== null && ! in_array($header['recommended'], $earlier, true)) {
            $this->problems[] = "{$name}: recommended must be the key of an earlier session";
        }

        $minutes = $this->fields($header['minutes'], "{$name}: minutes", ['min', 'max']);

        if (! is_int($minutes['min']) || ! is_int($minutes['max']) || $minutes['min'] < 1
            || $minutes['max'] < $minutes['min'] || $minutes['max'] > 65535) {
            $this->problems[] = "{$name}: minutes need whole numbers, with min no higher than max";
        }

        $kind = $header['kind'] ?? 'standard';

        if (! in_array($kind, self::KINDS, true)) {
            $this->problems[] = "{$name}: kind must be one of: ".implode(', ', self::KINDS);
        }

        $activity = "{$key}-A1";
        $resources = $this->resources($header['resources'], $name);

        foreach (['primary', 'fallback'] as $role) {
            if (! in_array($role, array_column($resources, 'role'), true)) {
                $this->problems[] = "{$name}: activity {$activity} has no {$role} resource";
            }
        }

        return [
            'key' => $key,
            'position' => $position,
            'title' => $this->text($header['title'], "{$name}: title"),
            'outcome' => $this->text($header['outcome'], "{$name}: outcome", null),
            'recommended' => $header['recommended'],
            'minutes_min' => $minutes['min'],
            'minutes_max' => $minutes['max'],
            'sections' => $this->sections($parts[2], $name),
            'review_prompt' => $this->text($header['review_prompt'], "{$name}: review_prompt", null),
            // One required activity per session (ADR-015).
            'activities' => [[
                'key' => $activity,
                'required' => true,
                'kind' => $kind,
                'checklist' => $this->checklist($header['checklist'], $name),
            ]],
            'resources' => $resources,
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function resources(mixed $resources, string $name): array
    {
        $result = [];

        foreach ($this->items($resources, "{$name}: resources") as $index => $item) {
            $where = "{$name}: resource ".($index + 1);
            $data = $this->fields($item, $where, ['role', 'title', 'access'], ['url']);

            if (! in_array($data['role'], self::ROLES, true)) {
                $this->problems[] = "{$where}: role must be one of: ".implode(', ', self::ROLES);
            }

            // Only the lesson itself has no address.
            if ($data['url'] !== null) {
                $url = $this->text($data['url'], "{$where}: url", 2048);

                if (! preg_match('#^https?://\S+$#', $url)) {
                    $this->problems[] = "{$where}: url must start with http:// or https://";
                }
            }

            $result[] = [
                'role' => $data['role'],
                'title' => $this->text($data['title'], "{$where}: title"),
                'url' => $data['url'],
                'access_label' => $this->text($data['access'], "{$where}: access", 80),
                'position' => $index + 1,
            ];
        }

        return $result;
    }

    /**
     * @return list<array{key: string, label: string}>
     */
    private function checklist(mixed $checklist, string $name): array
    {
        $result = [];

        foreach ($this->items($checklist, "{$name}: checklist") as $item) {
            $data = $this->fields($item, "{$name}: checklist", ['key', 'label']);

            $result[] = [
                'key' => $this->text($data['key'], "{$name}: checklist key", 40),
                'label' => $this->text($data['label'], "{$name}: checklist label"),
            ];
        }

        $this->unique(array_column($result, 'key'), "{$name}: checklist key");

        return $result;
    }

    /**
     * One "##" heading per section. A "##" inside a code block is not a heading.
     *
     * @return list<array{name: string, markdown: string}>
     */
    private function sections(string $body, string $name): array
    {
        $sections = [];
        $before = '';
        $inCode = false;

        foreach (explode("\n", $body) as $line) {
            if (preg_match('/^\s*(```|~~~)/', $line)) {
                $inCode = ! $inCode;
            }

            if (! $inCode && preg_match('/^## +(.+?)\s*$/', $line, $heading)) {
                $sections[] = ['name' => $heading[1], 'markdown' => ''];
            } elseif ($sections === []) {
                $before .= $line;
            } else {
                $sections[array_key_last($sections)]['markdown'] .= $line."\n";
            }
        }

        if (trim($before) !== '') {
            $this->problems[] = "{$name}: all lesson text needs a ## heading above it";
        }

        if ($sections === []) {
            $this->problems[] = "{$name}: the lesson has no sections";
        }

        foreach ($sections as &$section) {
            $section['markdown'] = trim($section['markdown']);

            if ($section['markdown'] === '') {
                $this->problems[] = "{$name}: the section \"{$section['name']}\" is empty";
            }

            $this->links($section['markdown'], $name);
        }

        unset($section);

        $this->unique(array_column($sections, 'name'), "{$name}: section");

        return $sections;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function projects(): array
    {
        $files = glob($this->path.'/*-segment.yaml') ?: [];

        return array_map(fn (string $file) => $this->project(basename($file)), $files);
    }

    /**
     * @return array<string, mixed>
     */
    private function project(string $filename): array
    {
        $data = $this->fields($this->yaml($filename), $filename, [
            'key', 'title', 'scope', 'brief', 'allowed_statuses', 'allowed_reasons', 'criteria', 'cases', 'files',
        ]);

        $allowed = fn (string $field) => array_map(
            fn (mixed $value) => $this->text($value, "{$filename}: {$field}", 40),
            $this->items($data[$field], "{$filename}: {$field}"),
        );

        $statuses = $allowed('allowed_statuses');
        $reasons = $allowed('allowed_reasons');

        $criteria = [];

        foreach ($this->items($data['criteria'], "{$filename}: criteria") as $index => $item) {
            $criterion = $this->fields($item, "{$filename}: criteria", ['key', 'name', 'check']);

            if (! in_array($criterion['check'], self::CHECK_TYPES, true)) {
                $this->problems[] = "{$filename}: check must be one of: ".implode(', ', self::CHECK_TYPES);
            }

            $criteria[] = [
                'key' => $this->text($criterion['key'], "{$filename}: criterion key", 40),
                'name' => $this->text($criterion['name'], "{$filename}: criterion name"),
                'check_type' => $criterion['check'],
                'position' => $index + 1,
            ];
        }

        $cases = [];

        foreach ($this->items($data['cases'], "{$filename}: cases") as $index => $item) {
            $case = $this->fields($item, "{$filename}: cases", ['case', 'status'], ['reason']);
            $key = $this->text($case['case'], "{$filename}: case", 40);

            if (! in_array($case['status'], $statuses, true)) {
                $this->problems[] = "{$filename}: {$key}: status is not in allowed_statuses";
            }

            if ($case['reason'] !== null && ! in_array($case['reason'], $reasons, true)) {
                $this->problems[] = "{$filename}: {$key}: reason is not in allowed_reasons";
            }

            $cases[] = [
                'case_key' => $key,
                'expected_status' => $case['status'],
                'expected_reason' => $case['reason'],
                'position' => $index + 1,
            ];
        }

        $copies = [];

        foreach ($this->items($data['files'], "{$filename}: files") as $item) {
            $file = $this->fields($item, "{$filename}: files", ['label', 'source']);
            $source = $this->text($file['source'], "{$filename}: file source");

            $copies[] = [
                'label' => $this->text($file['label'], "{$filename}: file label"),
                'filename' => basename($source),
                'content' => $this->copy($source, $filename),
            ];
        }

        $this->unique(array_column($criteria, 'key'), "{$filename}: criterion key");
        $this->unique(array_column($cases, 'case_key'), "{$filename}: case");
        $this->unique(array_column($copies, 'filename'), "{$filename}: file name");

        $brief = $this->text($data['brief'], "{$filename}: brief", null);
        $this->links($brief, $filename);

        return [
            'key' => $this->text($data['key'], "{$filename}: key", 40),
            'title' => $this->text($data['title'], "{$filename}: title"),
            'scope' => $this->text($data['scope'], "{$filename}: scope"),
            'brief' => $brief,
            'allowed_statuses' => $statuses,
            'allowed_reasons' => $reasons,
            'criteria' => $criteria,
            'cases' => $cases,
            'files' => $copies,
        ];
    }

    /**
     * @param  list<string>  $lessonKeys
     * @return list<array<string, mixed>>
     */
    private function prompts(array $lessonKeys): array
    {
        if (! is_file($this->path.'/self-check.yaml')) {
            return [];
        }

        $data = $this->fields($this->yaml('self-check.yaml'), 'self-check.yaml', ['session', 'prompts']);

        if (! in_array($data['session'], $lessonKeys, true)) {
            $this->problems[] = 'self-check.yaml: session must be the key of one of the sessions';
        }

        $prompts = [];

        foreach ($this->items($data['prompts'], 'self-check.yaml: prompts') as $index => $item) {
            $where = 'self-check.yaml: prompt '.($index + 1);
            // Only these two fields: the self-check has no answer key (AC-K4).
            $prompt = $this->fields($item, $where, ['prompt', 'explanation']);

            $prompts[] = [
                'lesson' => $data['session'],
                'position' => $index + 1,
                'prompt' => $this->text($prompt['prompt'], "{$where}: prompt", null),
                'explanation' => $this->text($prompt['explanation'], "{$where}: explanation", null),
            ];
        }

        return $prompts;
    }

    /** The text of a file in the content folder, with Unix line endings. */
    private function file(string $filename): string
    {
        $file = $this->path.'/'.$filename;

        if (! is_file($file)) {
            $this->problems[] = "{$filename}: the file is missing";

            return '';
        }

        return str_replace("\r\n", "\n", (string) file_get_contents($file));
    }

    /** A file copied into the version. It must sit beside the content folder. */
    private function copy(string $source, string $where): string
    {
        $root = realpath(dirname($this->path));
        $file = realpath($this->path.'/'.$source);

        if ($file === false || ! is_file($file) || ! str_starts_with($file, $root.DIRECTORY_SEPARATOR)) {
            $this->problems[] = "{$where}: cannot use the file {$source}";

            return '';
        }

        return str_replace("\r\n", "\n", (string) file_get_contents($file));
    }

    private function yaml(string $filename): mixed
    {
        return $this->parse($this->file($filename), $filename);
    }

    private function parse(string $yaml, string $where): mixed
    {
        try {
            return Yaml::parse($yaml);
        } catch (ParseException $e) {
            $this->problems[] = "{$where}: {$e->getMessage()}";

            return null;
        }
    }

    /**
     * Checks that $data has the required fields and no others.
     *
     * @param  list<string>  $required
     * @param  list<string>  $optional
     * @return array<string, mixed> Every named field, null when absent.
     */
    private function fields(mixed $data, string $where, array $required, array $optional = []): array
    {
        $names = [...$required, ...$optional];

        if (! is_array($data) || array_is_list($data)) {
            $this->problems[] = "{$where}: expected the fields ".implode(', ', $required);

            return array_fill_keys($names, null);
        }

        foreach (array_diff(array_keys($data), $names) as $unknown) {
            $this->problems[] = "{$where}: unknown field \"{$unknown}\"";
        }

        foreach ($required as $name) {
            if (! isset($data[$name])) {
                $this->problems[] = "{$where}: {$name} is missing";
            }
        }

        return array_merge(array_fill_keys($names, null), $data);
    }

    /**
     * @return list<mixed>
     */
    private function items(mixed $data, string $where): array
    {
        if (! is_array($data) || ! array_is_list($data) || $data === []) {
            $this->problems[] = "{$where}: expected a list with at least one item";

            return [];
        }

        return $data;
    }

    private function text(mixed $value, string $where, ?int $max = 255): string
    {
        // A missing value is already reported by fields().
        if ($value === null) {
            return '';
        }

        if (! is_string($value) || trim($value) === '') {
            $this->problems[] = "{$where}: expected some text";

            return '';
        }

        if ($max !== null && mb_strlen(trim($value)) > $max) {
            $this->problems[] = "{$where}: longer than {$max} characters";
        }

        return trim($value);
    }

    /**
     * @param  list<string>  $values
     */
    private function unique(array $values, string $what): void
    {
        foreach (array_keys(array_filter(array_count_values($values), fn (int $count) => $count > 1)) as $value) {
            $this->problems[] = "{$what} \"{$value}\" is used twice";
        }
    }

    /** A relative link would point nowhere once the text is in the app. */
    private function links(string $markdown, string $where): void
    {
        preg_match_all('/\]\(\s*([^)\s]+)/', $markdown, $matches);

        foreach ($matches[1] as $target) {
            if (! preg_match('#^(https?://|mailto:|/|\#)#', $target)) {
                $this->problems[] = "{$where}: the link {$target} must be a full address";
            }
        }
    }
}
