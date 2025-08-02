<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Services</title>
    <link rel="icon" href="{{ asset('images/logo.png') }}">
    <link rel="stylesheet" href="{{ asset('css/default-styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/main-pages.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">

    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css"
    />
    <style>
      .services-grid {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
          gap: 1rem;
          padding: 2rem;
      }
      .service-card {
          display: flex;
          justify-content: center;
          align-items: center;
          background: #0099ff;
          color: white;
          padding: 1rem;
          border-radius: 10px;
          font-weight: 600;
          text-decoration: none;
          transition: background-color 0.3s;
      }
      .service-card:hover {
          background-color: #007acc;
      }
    </style>
</head>

<body>
    @if(Auth::check())
        @include('partials.navbar-connected')
    @else
        @include('partials.navbar-unconnected')
    @endif

    <h1 style="text-align: center; margin-top: 30px;">Liste des Services</h1>

    <div class="services-grid">
        @foreach ($services as $service)
            <a href="{{ route('dashboard.stagiaires.byService', $service->id) }}" class="service-card">
                {{ $service->nom }}
            </a>
        @endforeach
    </div>

    @include('partials.footer')
</body>
</html>
