<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="NATT BI - Organisateur" />
    <title>@yield("titre")</title>
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link href="{{ asset('dist/css/dashboard.css') }}" rel="stylesheet" />
    <style>
      body { overflow-x: hidden; }
      @media (max-width: 767.98px) {
        .sidebar { display: none; }
        .sidebar.show { display: block !important; position: fixed; z-index: 1050; width: 280px; height: 100vh; }
        main { margin-left: 0 !important; padding-left: 1rem !important; padding-right: 1rem !important; }
        .navbar-brand span { display: none; }
      }
    </style>
  </head>
  <body>
    <nav class="navbar navbar-dark bg-success fixed-top">
      <div class="container-fluid">
        <button class="btn btn-success me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu">
          <i class="bi bi-list"></i>
        </button>
        <a class="navbar-brand" href="{{ route('organisateur.dashboard') }}">
          <i class="bi bi-cash-stack me-2"></i><span>NATT BI</span>
        </a>
        <div class="dropdown">
          <button class="btn btn-success dropdown-toggle" type="button" data-bs-toggle="dropdown">
            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-gear me-2"></i>Mon compte</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="dropdown-item" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                  <i class="bi bi-box-arrow-right me-2"></i>Deconnexion
                </a>
              </form>
            </li>
          </ul>
        </div>
      </div>
    </nav>

    <div class="container-fluid" style="margin-top: 60px;">
      <div class="row">
        <nav class="col-md-2 p-0 bg-light sidebar" id="sidebarMenu">
          <div class="position-sticky pt-3">
            <ul class="nav flex-column">
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('organisateur.dashboard') ? 'active' : '' }} rounded-0" href="{{ route('organisateur.dashboard') }}">
                  <i class="bi bi-house me-2"></i>Dashboard
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('organisateur.tontines.*') ? 'active' : '' }} rounded-0" href="{{ route('organisateur.tontines.index') }}">
                  <i class="bi bi-collection me-2"></i>Tontines
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('organisateur.membres.*') ? 'active' : '' }} rounded-0" href="{{ route('organisateur.membres.index') }}">
                  <i class="bi bi-people me-2"></i>Membres
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('organisateur.cotisations.*') ? 'active' : '' }} rounded-0" href="{{ route('organisateur.cotisations.index') }}">
                  <i class="bi bi-credit-card me-2"></i>Cotisations
                </a>
              </li>
              <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('organisateur.tours.*') ? 'active' : '' }} rounded-0" href="{{ route('organisateur.tours.index') }}">
                  <i class="bi bi-calendar-event me-2"></i>Tours
                </a>
              </li>
            </ul>
          </div>
        </nav>
        <main class="col-md-10 ms-sm-auto px-md-4">
          @yield('contenu')
        </main>
      </div>
    </div>
    <script src="{{ asset('/dist/js/bootstrap.bundle.min.js') }}"></script>
  </body>
</html>
