<?php
namespace App\Jobs;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
class HealthPingJob implements ShouldQueue
{
    use Queueable;
    public function __construct(public string $marker = 'default') {}
    public function handle(): void
    {
        Log::info('health-ping job ran', ['marker' => $this->marker]);
        Storage::put("health/queue-{$this->marker}.log", "job-ran:{$this->marker}");
    }
}
