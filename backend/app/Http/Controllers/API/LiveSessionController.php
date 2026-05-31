<?php

namespace App\Http\Controllers\API;

use App\Events\TranslationGenerated;
use App\Http\Controllers\Controller;
use App\Http\Helpers\AppData;
use App\Http\Requests\API\LiveAudioRequest;
use App\Http\Requests\API\LiveStartRequest;
use App\Http\Requests\API\LiveStopRequest;
use App\Http\Services\LiveSessionService;
use Illuminate\Http\Request;

class LiveSessionController extends Controller
{
    private LiveSessionService $service;

    private $repository;

    public function __construct(LiveSessionService $service)
    {
        $this->service = $service;
        $this->repository = $service->repository();
    }

    public function start(LiveStartRequest $request)
    {
        $session = $this->service->start($request->validated());

        return response()->json([
            'data' => [
                'session_id' => $session->id,
                'session' => $session,
            ],
            'status' => AppData::SUCCESS,
        ]);
    }

    public function audio(LiveAudioRequest $request)
    {
        $job = $this->service->queueAudio($request->validated());

        broadcast(new TranslationGenerated(
            sessionId: (int) $request->input('session_id'),
            zh: '这个衣服特别保暖',
            vi: 'Chiếc áo này giữ ấm rất tốt'
        ));

        return response()->json([
            'data' => [
                'job_id' => $job->id,
                'session_id' => (int) $request->input('session_id'),
                'queued' => true,
            ],
            'status' => AppData::SUCCESS,
        ]);
    }

    public function stop(LiveStopRequest $request)
    {
        $stopped = $this->service->stop((int) $request->input('session_id'));

        return response()->json([
            'data' => [
                'session_id' => (int) $request->input('session_id'),
                'stopped' => $stopped,
            ],
            'status' => $stopped ? AppData::SUCCESS : AppData::ERROR,
        ]);
    }

    public function transcripts(Request $request)
    {
        $sessionId = (int) $request->input('session_id');
        $list = $this->service->transcripts($sessionId);

        return response()->json([
            'data' => $list,
            'status' => AppData::SUCCESS,
        ]);
    }
}
