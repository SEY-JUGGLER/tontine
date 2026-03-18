<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="description" content="NATT BI - Administration" />
    <title>@yield("titre") - NATT BI Admin</title>
    <link href="{{ asset('dist/css/bootstrap.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
    <link href="{{ asset('dist/css/dashboard.css') }}" rel="stylesheet" />
    <style>
      body { overflow-x: hidden; }
      .bi { display: inline-block; width: 1rem; height: 1rem; vertical-align: -0.125em; }
      @media (max-width: 767.98px) {
        .sidebar { display: none; }
        .sidebar.show { display: block !important; position: fixed; z-index: 1050; width: 280px; height: 100vh; }
        main { margin-left: 0 !important; padding-left: 1rem !important; padding-right: 1rem !important; }
      }
    </style>
  </head>
  <body>
    @include('admin.navbar')
    <div class="container-fluid">
      <div class="row">
        @include('admin.sidebar')
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 py-3">
          @yield('contenue')
        </main>
      </div>
    </div>
    <script src="{{ asset('/dist/js/bootstrap.bundle.min.js') }}"></script>
    @yield('extrajs')
  </body>
</html>
