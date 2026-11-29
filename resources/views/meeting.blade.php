<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Visioconférence</title>
    <script src="https://meet.jit.si/external_api.js"></script>
</head>
<body>
    <p>Lien à partager : <strong>{{ url()->current() }}</strong></p>
    <div id="jitsi-container" style="width: 100%; height: 600px;"></div>

    <script>
        const domain = 'meet.jit.si';
        const options = {
            roomName: @json($roomName),
            width: '100%',
            height: 600,
            parentNode: document.querySelector('#jitsi-container'),
            lang: 'fr',
            userInfo: {
                displayName: 'Utilisateur Laravel'
            }
        };
        const api = new JitsiMeetExternalAPI(domain, options);
    </script>
</body>
</html>