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

Broadcast::channel('orders.{customerId}', function ($user, $customerId) {
    // When broadcasting from server, Laravel will call channel callback using currently authenticated user (web guard).
    // For customers, we expect customer guard authenticated. For simplicity:
    return auth('customer')->check() && auth('customer')->id() == (int)$customerId;
});

Broadcast::channel('presence.admins-customers', function ($user) {
    return ['id' => $user->id, 'name' => $user->name, 'role' => $user instanceof \App\Models\Admin ? 'admin' : 'customer'];
});