<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Twilio\Rest\Client;

class UtilityController extends Controller
{
    public function clearCaches(Request $request)
    {
        $this->guard($request);

        Artisan::call('optimize:clear');
        Artisan::call('responsecache:clear');

        if (! is_link(public_path('storage'))) {
            Artisan::call('storage:link');
        }

        return response()->json([
            'message' => 'Application caches were cleared successfully.',
        ]);
    }

    public function sendTwilioTest(Request $request)
    {
        $this->guard($request);

        $sid = config('services.twilio.sid');
        $token = config('services.twilio.token');
        $from = config('services.twilio.messaging_service_sid');
        $to = config('services.twilio.test_to');

        abort_if(blank($sid) || blank($token) || blank($from) || blank($to), 500, 'Twilio is not configured.');

        $twilio = new Client($sid, $token);
        $message = $twilio->messages->create($to, [
            'messagingServiceSid' => $from,
            'body' => 'Your message',
        ]);

        return response()->json([
            'sid' => $message->sid,
        ]);
    }

    private function guard(Request $request): void
    {
        if (app()->environment('local')) {
            return;
        }

        abort_unless($request->user() && (int) $request->user()->group_id === 1, 403);
    }
}
