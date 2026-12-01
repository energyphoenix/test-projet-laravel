<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

class MeetingController extends Controller
{
    public function create()
    {
        $roomName = 'LaravelVisio_' . Str::uuid();
        return redirect()->route('meeting.show', ['room' => $roomName]);
    }

    public function show(string $room)
    {
        return view('meeting', ['roomName' => $room]);
    }
}
