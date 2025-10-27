<!DOCTYPE html>
<html lang="ro">
<head>
    
    
    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-7163429762632544"
     crossorigin="anonymous"></script>
    
    
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-DPT0D4J0D3"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-DPT0D4J0D3');
</script>
    
    
    
    <meta name="google-site-verification" content="yJn4XxZ8H8q3sA-4p-bxyXesYOjbxeaPCJjNljhXESo" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name', 'Anunțuri'))</title>

    <!-- Bootstrap CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css">

    <!-- CSS personalizat -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/mvplogo.png') }}" type="image/png"/>

    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/mvplogo.png') }}" alt="Logo" class="d-inline-block align-middle" style="height: 40px;">
        </a>
        <!-- Toggler for mobile view -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Comută navigarea">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Menu -->
            <ul class="navbar-nav mr-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('ads.index') }}">
                        <i class="fas fa-bullhorn"></i> <!-- Bullhorn icon -->
                        Anunțuri
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="{{ route('ads.favorites') }}">
                        <i class="fas fa-heart"></i> <!-- Heart icon -->
                        Favorite
                        @php
                            $favoriteCount = count(session('favorites', []));
                        @endphp
                        @if($favoriteCount > 0)
                            <span class="badge badge-light">{{ $favoriteCount }}</span>
                        @endif
                    </a>
                </li>
                <!-- Links to pages (display only if pages exist in the database) -->
                @if(App\Models\Page::count())
                    @foreach(App\Models\Page::all() as $page)
                        <li class="nav-item">
                            <a class="nav-link text-white" href="{{ route('pages.show', $page->slug) }}">
                                <i class="fas fa-file-alt"></i> <!-- File icon -->
                                {{ $page->name }}
                            </a>
                        </li>
                    @endforeach
                @endif
            </ul>

            <!-- Right Menu -->
            <ul class="navbar-nav ml-auto">
                @guest
                    <!-- Dacă utilizatorul NU este autentificat: arată Login și Register (Sign in) -->
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}" style="color: #ff8c00; font-weight: bold;">
                            <i class="fas fa-sign-in-alt"></i> Log in
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}" style="color: #ff8c00; font-weight: bold;">
                            <i class="fas fa-user-plus"></i> Sign in
                        </a>
                    </li>
                @else
                                        <!-- Dropdown pentru utilizator autentificat -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
                           role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <!-- Imaginea de profil -->
                            <img src="{{ Auth::user()->profile_image ? asset('storage/' . Auth::user()->profile_image) : 'https://via.placeholder.com/40' }}"
                                 alt="Profil" class="rounded-circle mr-2" width="40" height="40">
                            <span class="text-white">{{ Auth::user()->name }}</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow-lg bg-dark text-white" aria-labelledby="navbarDropdown">
                            <!-- Header dropdown -->
                            <div class="dropdown-item-text text-center">
                                <img src="{{ Auth::user()->profile_image ? asset('storage/' . Auth::user()->profile_image) : 'https://via.placeholder.com/100' }}"
                                     alt="{{ Auth::user()->name }}" class="rounded-circle mb-2" width="60" height="60">
                                <strong>{{ Auth::user()->name }}</strong>
                                <br>
                                <small class="text-muted">{{ Auth::user()->email }}</small>
                            </div>
                            <div class="dropdown-divider" style="border-color: rgba(255,255,255,0.1);"></div>
                            <!-- Link-uri utile -->
                            <a class="dropdown-item text-white" href="{{ route('dashboard') }}">
                                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                            </a>
                            <a class="dropdown-item text-white" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user mr-2"></i> Profilul meu
                            </a>
                            <div class="dropdown-divider" style="border-color: rgba(255,255,255,0.1);"></div>
                            <!-- Logout -->
                            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </li>

                @endauth


                <li class="nav-item">
                    <a class="nav-link" href="{{ route('formular.show') }}" style="color: #ff8c00; font-weight: bold;">
                        <i class="fas fa-plus-circle"></i> Adaugă
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>


<!-- Conținut principal -->
<div class="container mt-4">
    @yield('content')
</div>

<!-- Footer -->
<footer class="bg-dark text-white mt-5">
    <div class="container py-4">
        <div class="row">
            <!-- Secțiune despre contact -->
            <div class="col-md-6">
                <h5>Contactați-ne</h5>
                <p>
                    Ne puteți contacta pentru orice întrebări, sugestii sau cereri legate de anunțurile noastre.
                    Echipa noastră este disponibilă de luni până vineri între orele 9:00 și 18:00 pentru a vă oferi suport.
                </p>
                <ul class="list-unstyled">
                    <li><i class="fas fa-envelope"></i> Email: <a href="mailto:autovotm@autovot.md" class="text-white">autovotm@autovot.md</a></li>
                    <li><i class="fas fa-phone"></i> Telefon: 068230005</li>
                </ul>
                <p>
                    Puteți folosi formularul alăturat pentru a ne trimite un mesaj direct. Răspundem cât mai repede posibil!
                </p>
            </div>
            <!-- Formular de contact -->
            <div class="col-md-6">
                <h5>Trimiteți-ne un mesaj</h5>
                <form action="{{ route('contact.submit') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nume</label>
                        <input type="text" class="form-control bg-secondary text-white border-0" id="name" name="name" placeholder="Numele dvs." required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" class="form-control bg-secondary text-white border-0" id="email" name="email" placeholder="Email-ul dvs." required>
                    </div>
                    <div class="form-group">
                        <label for="message">Mesaj</label>
                        <textarea class="form-control bg-secondary text-white border-0" id="message" name="message" rows="5" placeholder="Scrieți mesajul dvs. aici..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Trimite</button>
                </form>
            </div>
        </div>
        <!-- Secțiune pentru metode de plată -->
        <div class="row mt-4">
            <div class="col-12 text-center">
                <h5>Metode de plată acceptate</h5>
                <p>Puteți efectua plăți în siguranță cu cardul utilizând următoarele metode:</p>
                <div class="d-flex justify-content-center align-items-center">
                    <img src="{{ asset('images/stripe-logo.png') }}" alt="Stripe" style="height: 40px; margin: 0 10px;">
                    <img src="{{ asset('images/mastercard-logo.png') }}" alt="Mastercard" style="height: 40px; margin: 0 10px;">
                    <img src="{{ asset('images/visa-logo.png') }}" alt="Visa" style="height: 40px; margin: 0 10px;">
                </div>
            </div>
        </div>
    </div>
    <div class="text-center py-2">
        <small>&copy; {{ date('Y') }} Anunțuri. Toate drepturile rezervate.</small>
    </div>

</footer>

<!-- jQuery și Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- JS personalizat -->
<script src="{{ asset('js/app.js') }}"></script>

@stack('scripts')
</body>
</html>
