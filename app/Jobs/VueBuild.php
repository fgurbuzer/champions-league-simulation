<?php

namespace App\Jobs;

use App\Entities\ProjectBuild;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class VueBuild implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 1;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 3600;

    /**
     * @var ProjectBuild
     */
    protected $projectBuild;

    /**
     * Create a new job instance.
     *
     * @param ProjectBuild $this->projectBuild
     */
    public function __construct(ProjectBuild $projectBuild)
    {
        $this->projectBuild = $projectBuild;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Check no one has messed with the file
        if ($this->projectBuild->status != 'waiting') {
            return;
        }

        // Set to first step validating
        $this->projectBuild->setStatus('validating');
        $this->projectBuild->save();

//        try {
//
////                $this->projectBuild->setStatus('validation_failed');
////                $this->projectBuild->validating_errors = $csvValidator->getErrors();
////                $this->projectBuild->save();
//
//        } catch (\Exception $e) {
//            $this->projectBuild->setStatus('validation_failed');
////            $this->projectBuild->validating_errors = [
////                'code' => $e->getCode(),
////                'file' => $e->getFile(),
////                'line' => $e->getLine(),
////                'message' => $e->getMessage(),
////                'trace' => $e->getTraceAsString(),
////            ];
//            $this->projectBuild->save();
//
//            return;
//        }

        // Set to second step storing
        $this->projectBuild->setStatus('storing');
        $this->projectBuild->save();

        try {
            $project = $this->projectBuild->project;
            $subFolder = ($project->is_sub_folder) ? '/sub-folder' : '/top-level';
            // Copy base build
            $version = '/' . $project->version;
            $baseBuild = base_path('resources/vue-builds' . $subFolder . $version);
            $output = '';
            $returnVar = '';
            $projectFilePath = storage_path('app/builds/' . $project->id . '/' . time());
            echo sprintf('cp -R %s %s', $baseBuild, $projectFilePath) . PHP_EOL;
            exec(sprintf('cp -R %s %s', $baseBuild, $projectFilePath), $output, $returnVar);
//            var_dump($output);
//            var_dump($returnVar);
//            echo $returnVar . PHP_EOL;
            $find = [
                '%APP_NAME%',
                '%APP_DIR%',
                '%APP_URL%',
                '%MAIL_HOST%',
                '%MAIL_PORT%',
                '%MAIL_USERNAME%',
                '%MAIL_PASSWORD%',
                '%MAIL_ENCRYPTION%',
                '%MIX_APP_DIR%',
            ];

            $replace = [
                $project->app_name,
                $project->app_dir,
                $project->app_url,
                $project->mail_host,
                $project->mail_port,
                $project->mail_username,
                $project->mail_password,
                $project->mail_encryption,
                $project->mix_app_dir,
            ];

            $path = $projectFilePath . '/' . '.env';

            echo 'PATH: ' . $path;

            if (file_exists($path)) {
                file_put_contents($path, str_replace(
                    $find, $replace, file_get_contents($path)
                ));
            }
        } catch (\Exception $e) {
            $this->projectBuild->setStatus('storing_failed');
            $this->projectBuild->storing_errors = [
                'code' => $e->getCode(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ];
            $this->projectBuild->save();

            return;
        }

        // Set final step to complete
        $this->projectBuild->setStatus('complete');
        $this->projectBuild->save();

        return;
    }
}
