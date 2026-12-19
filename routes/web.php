<?php

use Illuminate\Support\Facades\Route;
use App\Models\Ticket;

Route::get('/', function () {
    return view('home');
});

Route::get('/ticket', function () {
    $last = Ticket::max('number') ?? 0;
    $ticket = Ticket::create([
        'number' => $last + 1,
        'status' => 'waiting',
    ]);
    return view('ticket', ['ticket' => $ticket]);
});
