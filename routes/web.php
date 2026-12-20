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

Route::get('/admin', function () {
    $serving = Ticket::where('status', 'serving')->first();
    $waiting = Ticket::where('status', 'waiting')->count();
    return view('admin', [
        'serving' => $serving,
        'waiting' => $waiting,
    ]);
});

Route::post('/admin/next', function () {
    Ticket::where('status', 'serving')
        ->update(['status' => 'done']);

    $next = Ticket::where('status', 'waiting')
        ->orderBy('number')
        ->first();

    if ($next) {
        $next->update(['status' => 'serving']);
    }

    return redirect('/admin');
});

Route::get('/display', function () {
    $serving = Ticket::where('status', 'serving')->first();
    $waiting = Ticket::where('status', 'waiting')->count();
    return view('display', [
        'serving' => $serving,
        'waiting' => $waiting,
    ]);
});

Route::post('/admin/reset', function () {
    Ticket::truncate();
    return redirect('/admin');
});
