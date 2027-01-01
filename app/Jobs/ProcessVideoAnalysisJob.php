<?php

namespace App\Jobs;

use App\Models\MatchAnalysis;
use App\Services\VideoAnalysisService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessVideoAnalysisJob implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $analysisId)
    {
    }

    public function handle(VideoAnalysisService $service): void
    {
        $analysis = MatchAnalysis::find($this->analysisId);

        if (!$analysis || $analysis->status === 'selesai') {
            return;
        }

        $service->process($analysis);
    }
}
