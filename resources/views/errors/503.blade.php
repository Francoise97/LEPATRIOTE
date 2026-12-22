<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Site en maintenance — {{ config('site.name') }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Source Sans 3', Arial, sans-serif;
            background: linear-gradient(135deg, #0a7a3f 0%, #0f2a1c 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .maintenance-container {
            background: white;
            border-radius: 20px;
            padding: 60px 40px;
            max-width: 500px;
            text-align: center;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .logo {
            font-size: 48px;
            font-weight: 700;
            color: #0a7a3f;
            margin-bottom: 20px;
            font-family: 'Merriweather', Georgia, serif;
        }
        .logo b {
            color: #c8202f;
        }
        .icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        h1 {
            font-size: 28px;
            color: #102018;
            margin-bottom: 16px;
        }
        p {
            color: #6b756f;
            line-height: 1.6;
            margin-bottom: 24px;
        }
        .progress {
            width: 100%;
            height: 6px;
            background: #e4e8e5;
            border-radius: 3px;
            overflow: hidden;
            margin-bottom: 24px;
        }
        .progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #0a7a3f, #3cb878);
            border-radius: 3px;
            animation: progress 2s ease-in-out infinite;
        }
        @keyframes progress {
            0% { width: 0%; }
            50% { width: 70%; }
            100% { width: 100%; }
        }
        .info {
            font-size: 14px;
            color: #6b756f;
            background: #f6f8f6;
            padding: 16px;
            border-radius: 12px;
        }
        @media (max-width: 480px) {
            .maintenance-container {
                padding: 40px 24px;
            }
            .logo {
                font-size: 36px;
            }
            h1 {
                font-size: 22px;
            }
        }
    </style>
</head>
<body>
    <div class="maintenance-container">
        <div class="logo">LE <b>PATRIOTE</b></div>
        <div class="icon">🔧</div>
        <h1>Site en maintenance</h1>
        <p>
            Nous effectuons une mise à jour pour améliorer votre expérience.
            Le site sera de retour très prochainement.
        </p>
        <div class="progress">
            <div class="progress-bar"></div>
        </div>
        <div class="info">
            <strong>En cas d'urgence :</strong><br>
            Contactez la rédaction via le formulaire de contact
        </div>
    </div>
</body>
</html>
