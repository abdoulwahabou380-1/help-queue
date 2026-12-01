<?php

use App\Models\Ticket;

use App\Http\Controllers\TopicController;

use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

C:\Users\Administrateur

Route::get('/hello', function () {
    return 'Hello from Laravel!';
});

Route::get('/hello/{name}', function (string $name) {
    return view('hello', ['name' => $name]);
});

Route::get('/tickets', [TicketController::class, 'index'])
    ->name('tickets.index');

Route::get('/tickets/create', [TicketController::class, 'create'])
    ->name('tickets.create');

Route::post('/tickets', [TicketController::class, 'store'])
    ->name('tickets.store');

Route::get('/tickets/{ticket}', [TicketController::class, 'show'])
    ->name('tickets.show');

Route::resource('tickets', TicketController::class)
    ->only(['index', 'create', 'store', 'show', 'update', 'destroy']);

Route::get('/topics/{topic}', [TopicController::class, 'show'])->name('topics.show');

Route::get('/queue.json', function () {
    return Ticket::with('topic')->waiting()->get();
});
