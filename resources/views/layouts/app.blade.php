<!DOCTYPE html>  
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ngabila Vaccine Center</title>

  {{-- Bootstrap 5 --}}
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  
  {{-- Font Awesome --}}
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    :root {
      --tosca: #20c9c0ff;
      --magenta: #e83e8c;
      --abu: #6c757d;
      --putih: #ffffff;
    }

    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f9f9fb;
      color: #333;
    }
    .h2-class{
      color: #20c9c0ff;
    }
    /* Navbar */
    .navbar-custom {
      background: var(--putih);
      border-bottom: 2px solid var(--tosca);
    }
    .navbar-brand {
      font-weight: 700;
      color: var(--tosca) !important;
    }
    .nav-link {
      font-weight: 600;
      color: #e83e8c !important;
      transition: 0.3s;
    }
    .nav-link:hover, .nav-link.active {
      color: var(--tosca) !important;
    }
    .navbar-toggler {
      border: none;
    }
    .navbar-toggler:focus {
      box-shadow: none;
    }

    /* Footer */
    footer {
      background-color: var(--tosca);
      color: var(--putih);
    }
    footer h5 {
      color: var(--putih);
    }
    footer p, footer a {
      color: #f1f1f1;
    }
    footer a:hover {
      color: var(--magenta);
    }

    .social-btn {
      background-color: var(--putih);
      color: var(--tosca);
      transition: 0.3s;
    }
    .social-btn:hover {
      background-color: var(--magenta);
      color: var(--putih);
    }
  </style>
</head>
<body>

  {{-- Navbar --}}
  <nav class="navbar navbar-expand-lg navbar-custom shadow-sm py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
        <img src="{{ asset('images/ngabilacare.png') }}" alt="Logo" style="height:100px;" class="me-2">
        <img src="{{ asset('images/ngabila_vaccine.jpeg') }}" alt="Logo" style="height:100px;" class="me-2">
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="fas fa-bars"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item"><a class="nav-link" href="{{ route('home') }}"><i class="fas fa-home me-1"></i> Home</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('agenda') }}"><i class="fas fa-calendar-alt me-1"></i> Agenda</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('dokumentasi') }}"><i class="fas fa-images me-1"></i> Dokumentasi</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('donasi') }}"><i class="fas fa-hand-holding-heart me-1"></i> Donasi</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('tentang_kami') }}"><i class="fas fa-hospital-user me-1"></i> Tentang Kami</a></li>
          <li class="nav-item"><a class="nav-link" href="{{ route('kontak') }}"><i class="fas fa-envelope me-1"></i> Kontak</a></li>
        </ul>
      </div>
    </div>
  </nav>

  {{-- Konten Halaman --}}
  <main>
    @yield('content')
  </main>

  {{-- Footer --}}
  <footer class="mt-5">
    <div class="container py-5">
      <div class="row">
        
        {{-- Logo & Deskripsi --}}
        <div class="col-md-4 mb-4">
          <div class="d-flex align-items-center mb-3">
            <img src="{{ asset('images/ngabilacare.png') }}" alt="Logo" style="height: 50px;" class="me-2">
            <h5 class="fw-bold">Ngabila Vaccine Center</h5>
          </div>
          <p>Kami berkomitmen untuk mewujudkan masyarakat sehat melalui program vaksinasi yang aman, terpercaya, dan inklusif.</p>
        </div>

        {{-- Navigasi --}}
        <div class="col-md-4 mb-4">
          <h5 class="fw-bold mb-3">Navigasi Cepat</h5>
          <ul class="list-unstyled">
            <li><a href="{{ route('home') }}" class="text-decoration-none"><i class="fas fa-home me-2"></i>Halaman Utama</a></li>
            <li><a href="{{ route('agenda') }}" class="text-decoration-none"><i class="fas fa-calendar-alt me-2"></i>Agenda</a></li>
            <li><a href="{{ route('dokumentasi') }}" class="text-decoration-none"><i class="fas fa-images me-2"></i>Dokumentasi</a></li>
            <li><a href="{{ route('donasi') }}" class="text-decoration-none"><i class="fas fa-hand-holding-heart me-2"></i>Donasi</a></li>
            <li><a href="{{ route('kontak') }}" class="text-decoration-none"><i class="fas fa-envelope me-2"></i>Kontak</a></li>
          </ul>
        </div>

        {{-- Kontak & Sosmed --}}
        <div class="col-md-4 mb-4">
          <h5 class="fw-bold mb-3">Hubungi Kami</h5>
          <p><i class="fas fa-map-marker-alt me-2"></i>Jl. Kesehatan No. 10, Jakarta</p>
          <p><i class="fas fa-phone me-2"></i>0812-8630-6290</p>
          <p><i class="fas fa-envelope me-2"></i>info@ngabilavaccine.org</p>
          <div class="mt-3">
            <a href="https://www.instagram.com/ngabilasalama" class="btn btn-light btn-sm rounded-circle social-btn me-2"><i class="fab fa-instagram"></i></a>
            <a href="https://wa.me/6281286306290" class="btn btn-light btn-sm rounded-circle social-btn me-2"><i class="fab fa-whatsapp"></i></a>
            <a href="https://www.TikTok.com/@ngabilasalama" class="btn btn-light btn-sm rounded-circle social-btn me-2"><i class="fab fa-tiktok"></i></a>
          </div>
        </div>

      </div>
    </div>
    
    {{-- Bottom Bar --}}
    <div class="text-center py-3" style="background: rgba(0,0,0,0.2);">
      <small>© {{ date('Y') }} Ngabila Vaccine Center. All rights reserved.</small>
    </div>
  </footer>

  {{-- Bootstrap JS --}}
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
