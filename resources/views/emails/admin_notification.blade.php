<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nouvelle Inscription</title>
</head>
<body>
    <h2>🎉 Nouvelle inscription sur Khaleen Schools</h2>
    
    <h3>Détails de l'établissement :</h3>
    <ul>
        <li><strong>Nom :</strong> {{ $school->name }}</li>
        <li><strong>Email :</strong> {{ $school->email }}</li>
        <li><strong>Téléphone :</strong> {{ $school->phone }}</li>
        <li><strong>Plan :</strong> {{ $school->plan }}</li>
        <li><strong>Ville :</strong> {{ $school->city }}</li>
        <li><strong>Pays :</strong> {{ $school->country }}</li>
        <li><strong>Élèves :</strong> {{ $school->staff_students ?? 'Non spécifié' }}</li>
        <li><strong>Enseignants :</strong> {{ $school->staff_teachers ?? 'Non spécifié' }}</li>
    </ul>

    <p><strong>Date d'inscription :</strong> {{ $school->created_at->format('d/m/Y H:i') }}</p>
    <p><strong>Clé publique :</strong> {{ $school->public_key }}</p>

    <hr>
    <p><em>Cet email a été généré automatiquement par le système Khaleen Schools.</em></p>
</body>
</html>