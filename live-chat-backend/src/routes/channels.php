<?php

use App\Models\Conversation;
use App\Models\Visitor;


Broadcast::channel('conversation.{conversationId}', function ($user, $conversationId) {

    $conversation = Conversation::find($conversationId);

    if (!$conversation) {
        return false;
    }

    // اگر ادمین است
    if ($user instanceof \App\Models\User) {
        return true;
    }

    // اگر visitor است
    if ($user instanceof Visitor) {
        return $conversation->visitor_id === $user->id;
    }

    return false;
});