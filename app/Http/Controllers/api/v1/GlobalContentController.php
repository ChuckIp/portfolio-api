<?php

namespace App\Http\Controllers\api\v1;

// Controllers
use App\Http\Controllers\Controller;

// Request Validation
use App\Http\Requests\GetGlobalContentRequest;

// Services
use App\Services\GlobalContentService;

// Laravel
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GlobalContentController extends Controller
{
    protected GlobalContentService $globalContentService;

    /**
     * Construct the controller
     *
     * @param GlobalContentService $service
     */
    public function __construct(GlobalContentService $service)
    {
        $this->globalContentService = $service;
    }

    /**
     * Index function, return global content
     * If no request params are given, return all global content
     * Accepted request params, id & title
     *
     * @param GetGlobalContentRequest $request
     * @return JsonResponse
     */
    public function index(GetGlobalContentRequest $request) : JsonResponse
    {
        $response = $this->globalContentService->resolveGlobalContent(
            $request->id,
            $request->title
        );

        if (!$response) {
            return response()->json(
                [
                    'message' => 'No global content found with the given parameters.'
                ],
                404
            );
        }

        return response()->json($response);
    }
}
