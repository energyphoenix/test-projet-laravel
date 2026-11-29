<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MeetingController extends Controller
{
    public function create()
    {
        $roomname = 'LaravelVisio_' . Str::uuid();
        return redirect()->route('meeting.show', ['room'=>$roomname]);
    }

    public function show(string $room)
    {
        return view('meeting', ['roomName' => $room]);
    }
}
