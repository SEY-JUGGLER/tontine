<header class="navbar sticky-top bg-dark flex-md-nowrap p-0 shadow">
      <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 py-3 text-white" href="{{ route('admin.dashboard') }}">
        <i class="bi bi-cash-stack me-2"></i>NATT BI
      </a>
      <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="navbar-nav d-none d-md-flex align-items-center ms-auto">
        <div class="nav-item text-nowrap px-3">
          <span class="nav-link text-white small">
            <i class="bi bi-person-circle me-1"></i>{{ auth()->user()->name }}
          </span>
        </div>
        <div class="nav-item dropdown">
          <a class="nav-link text-white px-3" href="#" role="button" data-bs-toggle="dropdown">
            <i class="bi bi-gear"></i>
          </a>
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
    </header>