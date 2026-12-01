<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes Vidéos</title>
</head>
<body>
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('videos.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="text" name="title" placeholder="Titre de la vidéo" required>
        <input type="file" name="video" accept="video/mp4,video/webm,video/ogg" required>
        <button type="submit">Importer</button>
    </form>

    <hr>

    @forelse ($videos as $video)
        <div style="margin-bottom: 24px;">
            <h3>{{ $video->title }}</h3>
            <video width="640" controls preload="metadata">
                <source src="{{ asset('storage/' . $video->file_path) }}" type="{{ $video->mime_type }}">
                Votre navigateur ne supporte pas la lecture vidéo.
            </video>
        </div>
    @empty
        <p>Aucune vidéo importée pour le moment.</p>
    @endforelse
</body>
</html>