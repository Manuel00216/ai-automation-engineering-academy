<?php

namespace App\Console\Commands;

use App\Actions\Content\ImportContent;
use App\Exceptions\InvalidContent;
use App\Exceptions\PublishedContentIsFrozen;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('content:import {folder : The content folder, for example content/m01}')]
#[Description('Import a content folder as a draft curriculum version')]
class ContentImport extends Command
{
    public function handle(ImportContent $import): int
    {
        $folder = $this->argument('folder');

        try {
            $result = $import->handle(is_dir($folder) ? $folder : base_path($folder));
        } catch (InvalidContent $e) {
            foreach ($e->problems as $problem) {
                $this->line($problem);
            }

            $this->error('The import failed. Nothing was saved.');

            return self::FAILURE;
        } catch (PublishedContentIsFrozen $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $version = $result['version'];

        $this->info(match ($result['outcome']) {
            ImportContent::CREATED => "Created draft version {$version->number}.",
            ImportContent::UPDATED => "Updated draft version {$version->number}.",
            default => "Nothing changed. Version {$version->number} ({$version->state}) already matches the files.",
        });

        $counted = fn (array $items, string $noun) => count($items).' '.Str::plural($noun, count($items));

        $this->line(sprintf(
            'In the files: %s, %s, %s.',
            $counted($result['content']['courses'][0]['modules'][0]['lessons'], 'session'),
            $counted($result['content']['projects'], 'project'),
            $counted($result['content']['prompts'], 'self-check prompt'),
        ));

        if ($result['repairedLinks']) {
            $this->warn('Some links differ from the files. A published link changes only by a link repair.');
        }

        return self::SUCCESS;
    }
}
