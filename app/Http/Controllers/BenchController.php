<?php

namespace App\Http\Controllers;

use App\Models\World;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BenchController extends Controller
{
    public function plaintext(): Response
    {
        return response('Hello, World!', 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }

    public function json(): JsonResponse
    {
        return response()->json(['message' => 'Hello, World!']);
    }

    public function db(): JsonResponse
    {
        return response()->json($this->randomWorld());
    }

    public function queries(Request $request): JsonResponse
    {
        $count = min(max((int) $request->query('queries', '1'), 1), 500);

        $worlds = [];
        for ($i = 0; $i < $count; $i++) {
            $worlds[] = $this->randomWorld();
        }

        return response()->json($worlds);
    }

    public function worlds(): JsonResponse
    {
        return response()->json(World::query()->orderBy('id')->limit(100)->get());
    }

    private function randomWorld(): World
    {
        return World::findOrFail(random_int(1, World::COUNT));
    }
}
