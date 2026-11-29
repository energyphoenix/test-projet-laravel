<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Vidéos</title>
</head>
<body>
    <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="title" placeholder="Titre de la vidéo" required>
        <input type="file" name="video" accept="video/mp4,video/webm" required>
        <button type="submit">Importer</button>
    </form>

    <hr>

    @foreach($videos as $video)
        <div>
            <h3>{{ $video->title }}</h3>
            <video width="640" controls>
                <source src="{{ asset('storage/' . $video->file_path) }}" type="{{ $video->mime_type }}">
            </video>
        </div>
    @endforeach
</body>
</html>