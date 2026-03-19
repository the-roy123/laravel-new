<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\Test_Job;

class Call extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'start:call';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Starts the test job';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $this->info('Starting the test job...');
        Test_Job::dispatch();
    }
}
