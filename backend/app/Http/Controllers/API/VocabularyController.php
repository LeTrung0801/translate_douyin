<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Helpers\AppData;
use App\Http\Requests\API\VocabularyStoreRequest;
use App\Http\Services\VocabularyService;
use Illuminate\Http\Request;

class VocabularyController extends Controller
{
    private VocabularyService $service;

    private $repository;

    public function __construct(VocabularyService $service)
    {
        $this->service = $service;
        $this->repository = $service->repository();
    }

    public function list(Request $request)
    {
        $inputs = [
            'keyword' => $request->get('keyword'),
            'hsk_level' => $request->get('hsk_level'),
            'page_size' => $request->get('page_size', 50),
            'sort' => $request->get('sort', ['frequency' => 'desc']),
        ];

        return response()->json([
            'data' => array_merge($this->service->list($inputs)->toArray(), ['options' => $inputs]),
            'status' => AppData::SUCCESS,
        ]);
    }

    public function detail(Request $request)
    {
        $data = [];
        if (!empty($request->input('id'))) {
            $data = $this->repository->findByPk($request->input('id')) ?? [];
        }

        return response()->json([
            'data' => $data,
            'status' => AppData::SUCCESS,
        ]);
    }

    public function store(VocabularyStoreRequest $request)
    {
        $vocabulary = $this->service->store($request->validated());

        return response()->json([
            'data' => $vocabulary,
            'status' => AppData::SUCCESS,
        ]);
    }
}
