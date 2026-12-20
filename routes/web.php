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
    if (!session('staff')) {
        return redirect('/login');
    }
    $serving = Ticket::where('status', 'serving')->first();
    $waiting = Ticket::where('status', 'waiting')->count();
    return view('admin', [
        'serving' => $serving,
        'waiting' => $waiting,
    ]);
});

Route::post('/admin/next', function () {
    if (!session('staff')) {
        return redirect('/login');
    }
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
    if (!session('staff')) {
        return redirect('/login');
    }
    Ticket::truncate();
    return redirect('/admin');
});

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function () {
    if (request('password') === 'clinic123') {
        session(['staff' => true]);
        return redirect('/admin');
    }
    return back()->with('error', 'Wrong password');
});

Route::post('/logout', function () {
    session()->forget('staff');
    return redirect('/');
});
