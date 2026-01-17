
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'COURS ET FORMATION EN LIGNE')</title>

    <!-- CSS -->
 <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

@yield('styles')  <!-- CSS spécifique à chaque page, chargé en dernier -->

</head>
<body>
    
 
   
    @include('partials.header')

  <main>
    @yield('content')
</main>


    @include('partials.footer')
    @auth
@php
    $recipients = \App\Models\User::where('id', '<>', auth()->id())->get();
@endphp




         

@endauth


<script>
document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.getElementById('menu-toggle');
    const navLinks = document.getElementById('nav-links');

    menuToggle.addEventListener('click', function () {
        navLinks.classList.toggle('active');
    });

    // Fermer le menu après clic sur un lien
    document.querySelectorAll('.nav-links a').forEach(link => {
        link.addEventListener('click', () => {
            navLinks.classList.remove('active');
        });
    });

    // MODALE LOGOUT
    const logoutBtn = document.getElementById('logoutBtn');
    const logoutModal = document.getElementById('logoutModal');
    const cancelLogout = document.getElementById('cancelLogout');

    if (logoutBtn) {
        logoutBtn.addEventListener('click', () => {
            logoutModal.style.display = 'flex';
        });
    }

    if (cancelLogout) {
        cancelLogout.addEventListener('click', () => {
            logoutModal.style.display = 'none';
        });
    }
});

document.addEventListener('DOMContentLoaded', function () {
    const btn = document.getElementById('menu-toggle');
    const menu = document.getElementById('nav-links');

    if (!btn || !menu) return;

    btn.addEventListener('click', function () {
        menu.classList.toggle('active');
    });
});
</script>

</body>
</html>
