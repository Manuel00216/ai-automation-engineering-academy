<?php

namespace App\Console\Commands;

use App\Actions\Content\PublishVersion;
use App\Models\CurriculumVersion;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('content:publish {version : The version number, for example 1.0} {--program=academy}')]
#[Description('Publish a draft curriculum version, which then cannot change')]
class ContentPublish extends Command
{
    public function handle(PublishVersion $publish): int
    {
        $number = $this->argument('version');

        $version = CurriculumVersion::where('number', $number)
            ->whereRelation('program', 'key', $this->option('program'))
            ->first();

        if (! $version) {
            $this->error("There is no version {$number}. Import the content first.");

            return self::FAILURE;
        }

        if ($version->isPublished()) {
            $this->info("Version {$number} is already published.");

            return self::SUCCESS;
        }

        if (! $this->confirm("Publish version {$number}? It cannot be changed afterwards.")) {
            $this->info('Nothing was published.');

            return self::SUCCESS;
        }

        $publish->handle($version);
        $this->info("Version {$number} is published.");

        return self::SUCCESS;
    }
}
