<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Bienvenue sur {{ $school->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 30px auto;
            background-color: #ffffff;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .header {
            background-color: #2e86de;
            color: #ffffff;
            padding: 20px;
            text-align: center;
        }
        .header img {
            max-width: 120px;
            margin-bottom: 10px;
        }
        .content {
            padding: 25px;
            color: #333333;
        }
        .content h2 {
            margin-top: 0;
            color: #2e86de;
        }
        .details {
            background-color: #f4f6f8;
            padding: 15px;
            margin: 20px 0;
            border-radius: 8px;
        }
        .details p {
            margin: 5px 0;
        }
        .btn {
            display: inline-block;
            background-color: #2e86de;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 25px;
            border-radius: 5px;
            font-weight: bold;
        }
        .footer {
            background-color: #f4f6f8;
            text-align: center;
            padding: 15px;
            font-size: 12px;
            color: #777777;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="header">
            <h1>Bienvenue sur {{ $school->name }} !</h1>
        </div>

        <div class="content">
            <h2>Bonjour {{ $eleve->prenom }} {{ $eleve->nom }},</h2>

            <p>🎉 Inscription réussi sur {{$school->name}}</p>

            <p>Nous sommes ravis de vous accueillir dans notre établissement. Voici un récapitulatif de vos informations :</p>

            <div class="details">
                <p><strong>Email :</strong> {{ $eleve->email }}</p>
                <p><strong>Téléphone :</strong> {{ $eleve->telephone }}</p>
                <p><strong>Classe :</strong> {{ $eleve->classe->nom }}</p>
                <p><strong>Nom du parent :</strong> {{ $eleve->parent_nom ?? 'Non renseigné' }}</p>
                <p><strong>Email du parent :</strong> {{ $eleve->parent_email ?? 'Non renseigné' }}</p>
            </div>


            <p>Encore une fois, bienvenue à <strong>{{ $school->name }}</strong> ! 🎉</p>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $school->name }}. Tous droits réservés.</p>
            <p>Contact : {{ $school->email }} | Téléphone : {{ $school->telephone }}</p>
        </div>
    </div>

    <p>Cet email est généré automatiquement par <a href="https://schools.khaleen.com/about">Khaleen Schools</a></p>
</body>
</html>
