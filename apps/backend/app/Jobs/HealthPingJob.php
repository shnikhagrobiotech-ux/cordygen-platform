<?php
namespace App\Jobs;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
class HealthPingJob implements ShouldQueue
{
    use Queueable;
    public function handle(): void { Log::info('health-ping job ran'); file_put_contents(storage_path('logs/queue-test.log'), 'job-ran'); }
}
