<?php

namespace App\Http\Controllers;

use App\Services\EduHelperAgentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EduHelperAgentController extends Controller
{
    public function __construct(
        private readonly EduHelperAgentService $eduHelperAgentService
    ) {}

    public function index(Request $request)
    {
        return view('chat', [
            'messages' => $this->eduHelperAgentService->history($request->session()->getId()),
        ]);
    }

    public function chat(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $result = $this->eduHelperAgentService->respond(
            $request->session()->getId(),
            trim($validated['message'])
        );

        return response()->json([
            'reply' => $result['reply'],
            'messages' => $result['messages'],
        ], $result['status'] ?? 200);
    }

    public function reset(Request $request): JsonResponse
    {
        $this->eduHelperAgentService->clear($request->session()->getId());

        return response()->json([
            'messages' => [],
        ]);
    }
}
