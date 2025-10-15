<!DOCTYPE html>
<html>
<head>
    <title>Mise à jour de votre candidature</title>
</head>
<body>
    <h1>Bonjour {{ $nom }},</h1>
    <p>Nous vous informons d'une mise à jour concernant votre candidature pour l'offre "{{ $offre }}".</p>
    
    @if($status == 'accepte')
        <p>Félicitations ! Votre candidature a été <strong>acceptée</strong>.</p>
        <p>Nous vous contacterons bientôt pour les prochaines étapes.</p>
    @elseif($status == 'rejete')
        <p>Nous sommes désolés, mais votre candidature a été <strong>rejetée</strong>.</p>
        <p>Merci pour votre intérêt et n'hésitez pas à postuler à d'autres offres.</p>
    @endif

    <p>Date : {{ $date }}</p>
    <p>Cordialement,<br>L'équipe de recrutement</p>
</body>
</html>