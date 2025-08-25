@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">

  {{-- Carousel Hero Section --}}
  <div id="heroCarousel" class="carousel slide shadow" data-bs-ride="carousel">
    <div class="carousel-inner">

      {{-- Slide 1 --}}
      <div class="carousel-item active">
        <img src="{{ asset('images/rsud_tamansari.jpg') }}" class="d-block w-100 carousel-img" alt="Vaksinasi 1">
        <div class="carousel-caption d-none d-md-block hero-caption rounded-3 p-4">
          <h1 class="fw-bold text-gradient">
            <i class="fas fa-syringe"></i> Selamat Datang di Ngabila Vaccine Center
          </h1>
          <p class="lead text-light">
            Bersama kita wujudkan masyarakat sehat melalui vaksinasi yang aman dan terpercaya.
          </p>
          <a href="{{ route('donasi') }}" class="btn btn-lg mt-3 btn-gradient shadow">
             <i class="fas fa-donate"></i> Dukung Kami
          </a>
        </div>
      </div>

      {{-- Slide 2 --}}
      <div class="carousel-item">
        <img src="{{ asset('images/rsud_tamansari.jpg') }}" class="d-block w-100 carousel-img" alt="Vaksinasi 2">
        <div class="carousel-caption d-none d-md-block bg-light bg-opacity-75 rounded-3 p-3">
          <h5 class="fw-bold text-tosca"><i class="fas fa-shield-alt"></i> Vaksinasi Aman & Nyaman</h5>
          <p class="text-secondary">Proses vaksinasi cepat, aman, dan terpercaya.</p>
        </div>
      </div>

      {{-- Slide 3 --}}
      <div class="carousel-item">
        <img src="{{ asset('images/rsud_tamansari.jpg') }}" class="d-block w-100 carousel-img" alt="Vaksinasi 3">
        <div class="carousel-caption d-none d-md-block bg-light bg-opacity-75 rounded-3 p-3">
          <h5 class="fw-bold text-gradient"><i class="fas fa-hand-holding-heart"></i> Ayo Dukung Donasi</h5>
          <p class="text-secondary">Bersama kita wujudkan masyarakat sehat melalui donasi.</p>
        </div>
      </div>
    </div>

    {{-- Control --}}
    <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
      <span class="carousel-control-prev-icon bg-dark rounded-circle p-3 shadow"></span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
      <span class="carousel-control-next-icon bg-dark rounded-circle p-3 shadow"></span>
    </button>
  </div>

  {{-- Card Section --}}
  <div class="container my-5">
    <div class="row text-center g-4">
      <div class="col-md-4">
        <div class="card shadow-lg border-0 h-100 hover-card" style="border-top: 5px solid #20c3c9ff;">
          <div class="card-body">
            <h5 class="fw-bold text-tosca"><i class="fas fa-calendar-alt"></i> Agenda Kedepan</h5>
            <p class="text-muted">Lihat jadwal vaksinasi terbaru dan acara kesehatan kami.</p>
            <a href="{{ route('agenda') }}" class="btn btn-outline-tosca btn-sm"><i class="fas fa-arrow-right"></i> Lihat Agenda</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-lg border-0 h-100 hover-card" style="border-top: 5px solid #20c3c9ff;">
          <div class="card-body">
            <h5 class="fw-bold text-gradient"><i class="fas fa-photo-video"></i> Dokumentasi</h5>
            <p class="text-muted">Galeri kegiatan vaksinasi & edukasi masyarakat terdahulu.</p>
            <a href="{{ route('dokumentasi') }}" class="btn btn-outline-tosca btn-sm"><i class="fas fa-arrow-right"></i> Lihat Dokumentasi</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card shadow-lg border-0 h-100 hover-card" style="border-top: 5px solid #20c3c9ff;">
          <div class="card-body">
            <h5 class="fw-bold text-tosca"><i class="fas fa-hand-holding-usd"></i> Cara Berdonasi</h5>
            <p class="text-muted">Dukung program vaksinasi dengan berdonasi.</p>
            <a href="{{ route('donasi') }}" class="btn btn-outline-tosca btn-sm"><i class="fas fa-arrow-right"></i> Donasi Sekarang</a>
          </div>
        </div>
      </div>
    </div>
  </div>

{{-- CSS Custom --}}
<style>
  .carousel-img {
    height: 480px;
    object-fit: cover;
  }
  @media (max-width: 768px) {
    .carousel-img { height: 250px; }
  }

  .hero-caption {
    background: rgba(0, 0, 0, 0.65);
  }

  /* Warna utama: tosca, putih, abu-abu */
  .text-gradient {
    background: linear-gradient(90deg, #20c3c9ff, #6c757d);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
  }

  .btn-gradient {
    background: linear-gradient(90deg, #20c3c9ff, #6c757d);
    border: none;
    color: #fff;
    transition: 0.3s;
  }
  .btn-gradient:hover {
    opacity: 0.9;
    transform: scale(1.05);
  }

  .text-tosca {
    color: #20c3c9ff !important;
  }

  .btn-outline-tosca {
    border: 1px solid #20c3c9ff;
    color: #20c3c9ff;
    transition: 0.3s;
  }
  .btn-outline-tosca:hover {
    background: #20c3c9ff;
    color: #fff;
  }

  .hover-card {
    transition: 0.3s;
  }
  .hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }
</style>
@endsection
