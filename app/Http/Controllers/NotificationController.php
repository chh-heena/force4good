<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $databaseNotifications = $user->notifications()->latest()->limit(20)->get();

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $databaseNotifications->map(function ($notification): array {
                $data = $notification->data;
                $link = $data['link'] ?? (isset($data['tagger_id'])
                    ? route('volunteers.show', $data['tagger_id'])
                    : route('profile'));

                return [
                    'id' => $notification->id,
                    'tagger_name' => $data['tagger_name'] ?? 'A volunteer',
                    'tagger_initials' => $data['tagger_initials'] ?? 'V',
                    'photo_url' => $data['photo_url'] ?? null,
                    'link' => $link,
                    'message' => ($data['tagger_name'] ?? 'A volunteer').' tagged you in a photo post',
                    'time' => $notification->created_at?->diffForHumans(),
                    'read_at' => $notification->read_at,
                    'created_at' => $notification->created_at,
                ];
            })->values(),
        ]);
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json(['unread_count' => 0]);
    }
}
