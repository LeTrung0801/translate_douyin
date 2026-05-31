<?php

namespace App\Http\Services;

use App\Http\Repositories\AiJobRepository;
use App\Http\Repositories\TranscriptRepository;
use Illuminate\Support\Carbon;

class LiveSessionService extends Service
{
    protected string $modelName = 'LiveSession';

    public function start(array $inputs)
    {
        return $this->repository()->create([
            'user_id' => $inputs['user_id'] ?? null,
            'title' => $inputs['title'] ?? 'Douyin Live',
            'source_type' => $inputs['source_type'] ?? 'douyin',
            'status' => 'started',
            'started_at' => Carbon::now(),
        ]);
    }

    public function queueAudio(array $inputs)
    {
        $repository = new AiJobRepository();

        return $repository->create([
            'type' => 'audio_chunk',
            'status' => 'pending',
            'payload' => [
                'session_id' => (int) $inputs['session_id'],
                'audio_path' => $inputs['audio_path'] ?? null,
                'audio_base64' => $inputs['audio_base64'] ?? null,
            ],
        ]);
    }

    public function stop(int $sessionId): bool
    {
        return $this->repository()->updateByPk($sessionId, [
            'status' => 'ended',
            'ended_at' => Carbon::now(),
        ]);
    }

    public function transcripts(int $sessionId)
    {
        $repository = new TranscriptRepository();

        return $repository->search([
            'session_id' => $sessionId,
        ], [
            'sort' => ['start_time' => 'asc'],
            'get' => true,
        ]);
    }
}
