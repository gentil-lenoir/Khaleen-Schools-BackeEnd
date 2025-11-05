<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bienvenue sur Khaleen Schools</title>
</head>
<body>
    <h2>Bienvenue sur Khaleen Schools !</h2>
    
    <p>Cher <strong>{{ $school->name }}</strong>,</p>

    <p>Félicitations ! Votre établissement a été enregistré avec succès sur notre plateforme.</p>

    <p>Maintenant, Téléchargez le pack des fichiers et apps de gestion, ou demandez le lien de téléchargement sur le <a href="http://127.0.0.1:8000/support" target="_blank" rel="noopener noreferrer">Support de Khaleen Schools</a></p>

    <p><a href="http://127.0.0.1:8000/support" target="_blank" rel="noopener noreferrer">Contactez Support de Khaleen Schools</a></p>

    <h3>📋 Récapitulatif de votre inscription :</h3>
    <ul>
        <li><strong>Plan :</strong> {{ ucfirst($school->plan) }}</li>
        <li><strong>Clé publique :</strong> {{ $school->public_key }}</li>
        <li><strong>Clé secrète :</strong> {{ $school->secret_key }}</li>
        <li><strong>Statut de paiement :</strong> En detté</li>
    </ul>

    <div style="background: #f8f9fa; padding: 15px; border-radius: 5px; margin: 20px 0;">
        <h4>🔐 Important : Sécurisez vos clés</h4>
        <p>Votre clé secrète est : <strong>{{ $school->secret_key }}</strong></p>
        <p><em>Conservez cette clé en lieu sûr, elle ne vous sera plus communiquée.</em></p>
    </div>

    <h3>🚀 Prochaines étapes :</h3>
    <ol>
        <li>Connectez-vous à votre espace administrateur</li>
        <li>Configurez vos classes et enseignants</li>
        <li>Importez vos données élèves</li>
        <li>Activez votre abonnement pour débloquer toutes les fonctionnalités</li>
    </ol>

    <p>Besoin d'aide ? Contactez notre support : <br><a href="mailto:khaleen.sites@outlook.com" target="_blank" rel="noopener noreferrer">khaleen.sites@outlook.com</a> ou sur WhatsApp : <a href="https://wa.me/243978089552" target="_blank" rel="noopener noreferrer">+243 978 089 552</a></p>

    <hr>
    <p><em>L'équipe Khaleen Schools<br>khaleen.sites@outlook.com</em></p>
</body>
</html>