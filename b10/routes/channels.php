<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Private channel for chat conversation
Broadcast::channel('chat.{conversationId}', function ($user, $conversationId) {
    $conversation = \App\Models\Conversation::find($conversationId);
    
    if (!$conversation) {
        return false;
    }

    // Allow if user is the customer or the assigned admin
    return $user->id === $conversation->customer_id 
        || $user->id === $conversation->admin_id
        || $user->role === 'admin';
});

// Private channel for admin to receive new conversations
Broadcast::channel('admin.conversations', function ($user) {
    return $user->role === 'admin';
});
