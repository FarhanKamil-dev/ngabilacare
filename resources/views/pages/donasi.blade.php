@extends('layouts.app')

@section('content')
<div class="container text-center">
  <h2 class="fw-bold text-primary mb-4">Cara Berdonasi</h2>
  <p class="lead">Mari dukung program vaksinasi dengan donasi Anda.</p>

  <div class="row g-4 justify-content-center">

    <!-- Card Produk 1 -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <img src="{{ asset('images/letella.jpeg') }}" 
             class="d-block w-100 img-clickable" 
             alt="Letella"
             style="max-height: 250px; object-fit: contain; cursor: pointer; background:#f8f9fa;">
        <div class="card-body">
          <h5 class="fw-bold">Produk: Letella</h5>
          <a href="https://bit.ly/donasingabilacare" target="_blank" class="btn btn-success mt-3 w-100">Beli Produk</a>
        </div>
      </div>
    </div>

    <!-- Card Produk 2 -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <img src="{{ asset('images/letella.jpeg') }}" 
             class="d-block w-100 img-clickable" 
             alt="Gardasil"
             style="max-height: 250px; object-fit: contain; cursor: pointer; background:#f8f9fa;">
        <div class="card-body">
          <h5 class="fw-bold">Produk: Gardasil</h5>
          <a href="https://bit.ly/donasingabilacare" target="_blank" class="btn btn-success mt-3 w-100">Beli Produk</a>
        </div>
      </div>
    </div>

    <!-- Card Produk 3 -->
    <div class="col-md-4">
      <div class="card shadow-sm h-100">
        <img src="{{ asset('images/letella.jpeg') }}" 
             class="d-block w-100 img-clickable" 
             alt="Influenza"
             style="max-height: 250px; object-fit: contain; cursor: pointer; background:#f8f9fa;">
        <div class="card-body">
          <h5 class="fw-bold">Produk: Influenza</h5>
          <a href="https://bit.ly/donasingabilacare" target="_blank" class="btn btn-success mt-3 w-100">Beli Produk</a>
        </div>
      </div>
    </div>

  </div>

  <!-- Card Transfer -->
  <div class="card shadow-sm mx-auto mt-5" style="max-width: 600px;">
    <div class="card-body">
      <h5 class="fw-bold">Transfer ke Rekening</h5>
      <p>Bank BNI <br> No. Rekening: 1845933201 <br> A/N Ngabila Salama</p>
      <hr>
      <h5 class="fw-bold">Konfirmasi Donasi</h5>
      <p>Kirim bukti transfer ke WhatsApp: <b>0812-8630-6290</b></p>
    </div>
  </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content bg-transparent border-0">
      <img id="modalImage" src="" class="img-fluid rounded shadow">
    </div>
  </div>
</div>

<!-- Script untuk klik gambar -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll('.img-clickable').forEach(img => {
      img.addEventListener('click', function() {
        document.getElementById('modalImage').src = this.src;
        new bootstrap.Modal(document.getElementById('imageModal')).show();
      });
    });
  });
</script>
@endsection
