<?php

namespace App\Extensions\OpenAIRealtimeChat\System\Http\Controllers;

use App\Domains\Entity\Enums\EntityEnum;
use App\Domains\Entity\Facades\Entity as EntityFacade;
use App\Helpers\Classes\Helper;
use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\RateLimiter;

class RealtimeVoiceChatController extends Controller
{
    public function checkBalance(?bool $onStart = false): JsonResponse
    {
        if (Helper::appIsDemo()) {
            $key = ($onStart ? 'onstart-chat-Log:attempt:' : 'chat-attempt:') . (request()?->header('cf-connecting-ip') ?? request()?->ip());
            $tryCount = $onStart ? 2 : 6;
            if (! RateLimiter::tooManyAttempts($key, $tryCount)) {
                RateLimiter::hit($key, 60 * 60 * 24);

                return response()->json(['status' => 'success', 'message' => 'Demo mode'], 200);
            }

            return response()->json(['status' => 'error', 'message' => 'Exceeded messages limit on demo'], 200);
        }

        $driver = EntityFacade::driver(EntityEnum::GPT_4_O_REALTIME_PREVIEW);

        try {
            $driver->redirectIfNoCreditBalance();
        } catch (Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'status'  => 'error',
            ], 200);
        }

        return response()->json(['status' => 'success', 'message' => ''], 200);
    }
}
