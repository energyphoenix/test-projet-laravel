<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();
        return view ('videos.index', compact('videos'));
    }

    public function store(Request $request){
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|file|mimetypes:video/mp4,video/webm,video/ogg|max:102400', // max 100MB
        ]);

        $file = $request->file('video');
        $path = $file->store('videos', 'public');

       Video::create([
            'title' => $request->title,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
        ]);

        return back()->with('success', 'Video importé avec succès.');
    }
}
