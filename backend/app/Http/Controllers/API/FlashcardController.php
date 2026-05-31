<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Helpers\AppData;
use App\Http\Requests\API\FlashcardStoreRequest;
use App\Http\Services\FlashcardService;
use Illuminate\Http\Request;

class FlashcardController extends Controller
{
    private FlashcardService $service;

    private $repository;

    public function __construct(FlashcardService $service)
    {
        $this->service = $service;
        $this->repository = $service->repository();
    }

    public function list(Request $request)
    {
        $inputs = [
            'user_id' => $request->get('user_id'),
            'keyword' => $request->get('keyword'),
            'page_size' => $request->get('page_size', 50),
            'sort' => $request->get('sort', ['created_at' => 'desc']),
        ];

        return response()->json([
            'data' => array_merge($this->service->list($inputs)->toArray(), ['options' => $inputs]),
            'status' => AppData::SUCCESS,
        ]);
    }

    public function store(FlashcardStoreRequest $request)
    {
        $flashcard = $this->service->store($request->validated());

        return response()->json([
            'data' => $flashcard,
            'status' => AppData::SUCCESS,
        ]);
    }
}
