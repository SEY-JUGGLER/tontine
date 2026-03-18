<div class="sidebar border-end col-md-3 col-lg-2 p-0 bg-body-tertiary">
  <div class="offcanvas-md offcanvas-end bg-body-tertiary" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title" id="sidebarMenuLabel">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body d-md-flex flex-column p-0 pt-lg-3 overflow-y-auto">
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.dashboard') ? 'active' : '' }} rounded-0" aria-current="page" href="{{ route('admin.dashboard') }}">
            <i class="bi bi-house"></i>
            Dashboard
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.tontines.*') ? 'active' : '' }} rounded-0" href="{{ route('admin.tontines.index') }}">
            <i class="bi bi-collection"></i>
            Tontines
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.membres.*') ? 'active' : '' }} rounded-0" href="{{ route('admin.membres.index') }}">
            <i class="bi bi-people"></i>
            Membres
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.cotisations.*') ? 'active' : '' }} rounded-0" href="{{ route('admin.cotisations.index') }}">
            <i class="bi bi-credit-card"></i>
            Cotisations
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.tours.*') ? 'active' : '' }} rounded-0" href="{{ route('admin.tours.index') }}">
            <i class="bi bi-calendar-event"></i>
            Tours
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 {{ request()->routeIs('admin.organisateurs.*') ? 'active' : '' }} rounded-0" href="{{ route('admin.organisateurs.index') }}">
            <i class="bi bi-person-badge"></i>
            Organisateurs
          </a>
        </li>
      </ul>

      <hr class="my-3" />
      <ul class="nav flex-column mb-auto">
        <li class="nav-item">
          <a class="nav-link d-flex align-items-center gap-2 rounded-0" href="{{ route('profile.edit') }}">
            <i class="bi bi-gear-wide-connected"></i>
            Mon compte
          </a>
        </li>
        <li class="nav-item">
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <a class="nav-link d-flex align-items-center gap-2 rounded-0" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
              <i class="bi bi-door-closed"></i>
              Deconnexion
            </a>
          </form>
        </li>
      </ul>
    </div>
  </div>
</div>
