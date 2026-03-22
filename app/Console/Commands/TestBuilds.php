<?php

namespace App\Console\Commands;

use App\Entities\Project;
use App\Entities\ProjectBuild;
use App\Jobs\VueBuild;
use Illuminate\Console\Command;

class TestBuilds extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'builds:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {
//        Storage::disk('local')->putFileAs('/rate-files/', $request->file('file'), $fileName);

        $project = Project::findOrFail(1);
        $projectBuild = new ProjectBuild([
            'file_path' => 'app/rate-files/'
        ]);

        $projectBuild->setStatus('waiting');
        $projectBuild->project()->associate($project);
        $projectBuild->save();

        VueBuild::dispatch($projectBuild);
    }
}
