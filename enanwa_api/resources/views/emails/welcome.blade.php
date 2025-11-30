<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue sur Énanwa</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header {
            background-color: #1173d4;
            color: white;
            padding: 30px 20px;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 28px;
        }

        .content {
            padding: 40px 30px;
            color: #333;
            line-height: 1.6;
        }

        .content h2 {
            color: #1173d4;
            margin-top: 0;
        }

        .button {
            display: inline-block;
            background-color: #1173d4;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
        }

        .footer {
            background-color: #f9f9f9;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #666;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🎉 Bienvenue sur Énanwa !</h1>
        </div>

        <div class="content">
            <h2>Bonjour {{ $userName }},</h2>

            <p>Nous sommes ravis de vous accueillir sur <strong>Énanwa</strong>, votre nouvelle plateforme B2B de
                commande simplifiée !</p>

            <p>Votre compte a été créé avec succès. Vous pouvez maintenant :</p>
            <ul>
                <li>✅ Parcourir notre catalogue de produits</li>
                <li>✅ Passer des commandes facilement</li>
                <li>✅ Suivre vos commandes en temps réel</li>
                <li>✅ Gérer votre profil professionnel</li>
            </ul>

            <p>Pour commencer, connectez-vous à votre compte et découvrez toutes les fonctionnalités qui vous attendent.
            </p>

            <center>
                <a href="{{ config('app.url') }}" class="button">Accéder à mon compte</a>
            </center>

            <p style="margin-top: 30px; color: #666; font-size: 14px;">
                Si vous avez des questions, n'hésitez pas à contacter notre équipe support.
            </p>
        </div>

        <div class="footer">
            <p>© {{ date('Y') }} Énanwa. Tous droits réservés.</p>
            <p>Ceci est un email automatique, merci de ne pas y répondre.</p>
        </div>
    </div>
</body>

</html>

