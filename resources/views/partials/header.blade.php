<header>
    <nav class="navbar">
        <div class="logo">
            <h2>Gestion des cours</h2>
        </div>

        <!-- Bouton menu mobile -->
        <div class="menu-toggle" id="menu-toggle">☰</div>

        <!-- Liens de navigation -->
        <ul class="nav-links" id="nav-links">
            <li><a href="/">Accueil</a></li>
            <li><a href="/cours">Cours</a></li>
            <li><a href="/formations">Formations</a></li>
            <li><a href="{{ route('about') }}">À propos</a></li>

            @guest
                <li><a href="{{ route('login') }}">Connexion</a></li>
            @endguest
        </ul>

        @auth
            <div class="user-logout">
                <span>Bonjour, {{ Auth::user()->name }}</span>
                <button id="logoutBtn" class="btn-logout">Déconnexion</button>
            </div>
        @endauth
    </nav>

    <!-- Modale de déconnexion -->
    @auth
    <div id="logoutModal" class="modal">
        <div class="modal-content">
            <h3>Déconnexion</h3>
            <p><strong>Nom :</strong> {{ Auth::user()->name }}</p>
            <p><strong>Email :</strong> {{ Auth::user()->email }}</p>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-confirm">Confirmer</button>
                <button type="button" id="cancelLogout" class="btn-cancel">Annuler</button>
            </form>
        </div>
    </div>
    @endauth
</header>
