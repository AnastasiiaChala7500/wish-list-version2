<?php

namespace App\Http\Controllers\Telegram;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TelegramController extends Controller
{

    public function webhook(Request $request): JsonResponse
    {
        Log::info('StartCommand: handle');
        return response()->json(['ok' => true]);
    }
}
