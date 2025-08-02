<nav class="sidebar">
    <div class="menu-content">
        @if(Auth::check())
        <div class="user-info">
            <img src="{{ asset(Auth::user()->image) }}" alt="Image de l'utilisateur" />
            <div class="user-details">
                <h3 class="user-name">{{ Auth::user()->fullname }}</h3>
                <p class="user-status">En ligne</p>
            </div>
        </div>
        @endif

        <ul class="menu-items" id="menu1">
            <li class="item tooltip {{ request()->routeIs('dashboard.main') ? 'active' : '' }}">
                <div>
                    <a href="{{ route('dashboard.main') }}">
                        <i class="fas fa-tachometer-alt"></i>
                        <span>Tableau de bord</span>
                    </a>
                    <div class="tooltiptext">Tableau de bord</div>
                </div>
            </li>
 
          @php
    // Récupération des 15 services s'ils ne sont pas déjà passés depuis le contrôleur
    $sidebarServices = $sidebarServices ?? \App\Models\Service::orderBy('nom')->limit(15)->get();
@endphp

<ul class="submenu-services">
  @foreach($sidebarServices as $srv)
    <li class="item service-item {{ (request()->routeIs('dashboard.stagiaires.byService') && request()->route('id') == $srv->id) ? 'active' : '' }}">
      <a class="service-link" href="{{ route('dashboard.stagiaires.byService', $srv->id) }}">
        <i class="fas fa-building"></i>
        <span>{{ $srv->nom }}</span>
      </a>
    </li>
  @endforeach
</ul>


   

   

            <li class="item tooltip {{ request()->routeIs('dashboard.settings') ? 'active' : '' }}">
                <div>
                    <a href="{{ route('dashboard.settings') }}">
                        <i class="fas fa-gear"></i>
                        <span>Paramètres</span>
                    </a>
                    <div class="tooltiptext">Paramètres</div>
                </div>
            </li>

            <li class="item tooltip {{ request()->routeIs('dashboard.help') ? 'active' : '' }}">
                <a href="{{ route('dashboard.help') }}">
                    <i class="fas fa-question-circle"></i>
                    <span>Aide</span>
                </a>
                <div class="tooltiptext">Aide</div>
            </li>

            <li class="item tooltip">
                <a href="{{ route('logout') }}">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
                <div class="tooltiptext">Déconnexion</div>
            </li>
        </ul>

        {{-- Garder les anciens boutons Ajouter / Modifier / Supprimer --}}
        <ul class="menu-items" id="menu2">
            <div class="menu-title">
                <i class="fas fa-chevron-left"></i>
                <span>Retour</span>
            </div>
            <li class="item tooltip {{ request()->routeIs('dashboard.add-intern') ? 'active' : '' }}">
                <a href="{{ route('dashboard.add-intern') }}">
                    <i class="fas fa-user-plus"></i>
                    <span>Ajouter un stagiaire</span>
                </a>
                <div class="tooltiptext">Ajouter</div>
            </li>
            <li class="item tooltip {{ request()->routeIs('dashboard.edit-intern') ? 'active' : '' }}">
                <a href="{{ route('dashboard.edit-intern') }}">
                    <i class="fas fa-user-edit"></i>
                    <span>Modifier un stagiaire</span>
                </a>
                <div class="tooltiptext">Modifier</div>
            </li>
            <li class="item tooltip {{ request()->routeIs('dashboard.delete-intern') ? 'active' : '' }}">
                <a href="{{ route('dashboard.delete-intern') }}">
                    <i class="fas fa-user-minus"></i>
                    <span>Supprimer un stagiaire</span>
                </a>
                <div class="tooltiptext">Supprimer</div>
            </li>
        </ul>
    </div>
</nav>
