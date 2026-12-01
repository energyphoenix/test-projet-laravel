<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function index()
    {
        $videos = Video::latest()->get();
        return view('videos.index', compact('videos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'video' => 'required|file|mimetypes:video/mp4,video/webm,video/ogg|max:102400',
        ]);

        $file = $request->file('video');
        $path = $file->store('videos', 'public');

        Video::create([
            'title' => $request->title,
            'file_path' => $path,
            'mime_type' => $file->getClientMimeType(),
        ]);

        return back()->with('success', 'Vidéo importée avec succès.');
    }
}
