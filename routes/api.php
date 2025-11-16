<?php

use App\Services\OpenRouterActorService;
use Illuminate\Support\Facades\Route;

Route::get('/actors/prompt-validation', static function () {
    return response()->json([
        "message" => app(OpenRouterActorService::class)->getPromptMessage(),
    ]);
});
