<?php

use App\Http\Controllers\ProfileController;
use App\Models\Message;
use App\Models\Order;
use App\Models\Room;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/orders/{order}', function (Order $order) {
    return view('order', [
        "order" => $order
    ]);
});
Route::get('/rooms/{room}', function (Room $room) {
    return view('room', [
        "room" => $room
    ]);
})->middleware(['auth', 'verified'])->name('room');
Route::get('/whisper', function () { 
    return view('dashboard2');
})->middleware(['auth', 'verified'])->name('room');

Route::get('/broadcast', function () {
    broadcast(new \App\Events\Example(
        User::find(1), 
        Message::create(['user_id' => 1, 'content' => 'Hello World!']) 
    ));

    // broadcast(new \App\Events\Chat\ExampleTwo());
    // return 'Broadcasted!';


});
Route::get('/broadcasting', function () {
    sleep(3);
    broadcast(new \App\Events\OrderDispatched(Order::find(1)));
    sleep(5);
    broadcast(new \App\Events\OrderDelivered(Order::find(1)));
    return 'Broadcasted!';
});


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
