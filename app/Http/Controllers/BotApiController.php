<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BotApiController extends Controller
{
    public function login(Request $request)
    {
        $configuredSecret = trim((string) env('TELEGRAM_WEBHOOK_SECRET', ''));
        $requestSecret = trim((string) ($request->header('x-webhook-secret') ?? $request->input('webhookSecret', '')));

        if ($configuredSecret !== '' && $requestSecret !== $configuredSecret) {
            return response()->json(['error' => 'Invalid webhook secret.'], 401);
        }

        $email = strtolower(trim((string) ($request->input('email') ?? $request->input('username', ''))));
        $password = (string) $request->input('password', '');
        $telegramUserId = trim((string) $request->input('telegramUserId', ''));

        if ($email === '' || $password === '') {
            return response()->json(['error' => 'Email and password are required.'], 422);
        }

        $user = User::where('email', $email)->first();
        if (!$user || !$user->password || !Hash::check($password, $user->password)) {
            return response()->json(['error' => 'Invalid Finva account email or password.'], 401);
        }

        $workspace = Workspace::firstOrCreate(
            ['user_id' => $user->id],
            [
                'plan_id' => 'free-trial',
                'plan_name' => 'Free Trial',
                'billing' => 'trial',
                'trial_ends_at' => now()->addDays(7),
                'bot_username' => ltrim(trim((string) env('TELEGRAM_BOT_USERNAME', 'FinvaBot')), '@') ?: 'FinvaBot',
            ]
        );

        if ($telegramUserId !== '' && preg_match('/^\d{4,20}$/', $telegramUserId)) {
            $owner = Workspace::where('telegram_user_id', $telegramUserId)->first();
            if (!$owner || $owner->user_id === $user->id) {
                if ($workspace->telegram_user_id !== $telegramUserId) {
                    $workspace->update([
                        'telegram_user_id' => $telegramUserId,
                        'telegram_connected' => true,
                        'telegram_connected_at' => now(),
                    ]);
                }
            }
        }

        return response()->json([
            'ok' => true,
            'userId' => $user->id,
            'email' => $user->email,
            'planId' => $workspace->plan_id,
            'telegramUserId' => $workspace->telegram_user_id,
            'googleSheetUrl' => $workspace->google_sheet_url,
            'googleSheetName' => $workspace->google_sheet_name,
            'googleSheetAutoSync' => $workspace->google_sheet_auto_sync,
        ]);
    }

    public function lookupByTelegramId(Request $request, string $telegramUserId)
    {
        $configuredSecret = trim((string) env('TELEGRAM_WEBHOOK_SECRET', ''));
        $requestSecret = trim((string) $request->header('x-webhook-secret', ''));

        if ($configuredSecret !== '' && $requestSecret !== $configuredSecret) {
            return response()->json(['error' => 'Invalid webhook secret.'], 401);
        }

        $workspace = Workspace::where('telegram_user_id', trim($telegramUserId))
            ->where('telegram_connected', true)
            ->first();

        if (!$workspace) {
            return response()->json(['error' => 'Telegram User ID is not linked to any Finva workspace.'], 404);
        }

        return response()->json([
            'userId' => $workspace->user_id,
            'planId' => $workspace->plan_id,
            'telegramUserId' => $workspace->telegram_user_id,
            'googleSheetUrl' => $workspace->google_sheet_url,
            'googleSheetName' => $workspace->google_sheet_name,
            'googleSheetAutoSync' => $workspace->google_sheet_auto_sync,
        ]);
    }
}