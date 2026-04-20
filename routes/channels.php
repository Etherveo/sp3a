<?php

use App\Models\Conversation;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('chat.{chatId}', function ($user, $chatId) {
    $role = (string) ($user->role ?? 'user');

    if (in_array($role, ['operator', 'admin'], true)) {
        return true;
    }

    return Conversation::query()
        ->where('chat_id', $chatId)
        ->where('created_by', $user->uid ?? $user->id ?? 0)
        ->exists();
});

Broadcast::channel('operators.inbox', function ($user) {
    return in_array((string) ($user->role ?? ''), ['operator', 'admin'], true);
});