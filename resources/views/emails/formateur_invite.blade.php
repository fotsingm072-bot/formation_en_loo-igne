<h2>Bienvenue {{ $email }}</h2>

<p>
    Vous avez été ajouté comme formateur sur la plateforme. <br>
    Cliquez sur le lien ci-dessous pour définir votre mot de passe :
</p>

<p>
    <a href="{{ url('/reset-password/' . $token . '?email=' . urlencode($email)) }}">
        Définir mon mot de passe
    </a>
</p>

<p>Merci !</p>
