<?php

use App\Models\Order;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::routes(['middleware' => ['web', 'auth']]);

Broadcast::channel('users.{id}', function (User $user, $id) {
    return (int) $user->id === (int) $id;
});
Broadcast::channel('orders.{orderId}', function (User $user,Order $orderId) {
    if($user->id !== Order::findOrNew($orderId)->user_id) {
        return false;
    }
    return true;
});

Broadcast::channel('rooms.{room}', function (User $user, Room $room) {
   return $user->only('id', 'name');
});

Broadcast::channel('chat', function () {
    // Assuming you have a Chat model and it has a method to check if the user is part of the chat
    
});
Broadcast::channel('app',function(User $user){
    return true;
});