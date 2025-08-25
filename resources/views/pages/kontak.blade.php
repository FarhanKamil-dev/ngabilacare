@extends('layouts.app')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">
        <i class="fas fa-address-book me-2"></i> Kontak Kami
      </h2>
      <p class="text-muted">Hubungi kami untuk informasi lebih lanjut atau layanan kesehatan</p>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
          <div class="card-body p-4">
            <h5 class="fw-bold mb-3"><i class="fas fa-map-marker-alt text-danger me-2"></i>Alamat</h5>
            <p>Jl. Contoh Sehat No. 12, Jakarta Barat</p>

            <h5 class="fw-bold mb-3"><i class="fas fa-phone-alt text-success me-2"></i>Telepon</h5>
            <p>0812-8630-6290</p>

            <h5 class="fw-bold mb-3"><i class="fas fa-envelope text-warning me-2"></i>Email</h5>
            <p>info@ngabilavaccinecenter.org</p>

            <h5 class="fw-bold mb-3"><i class="fab fa-whatsapp text-success me-2"></i>WhatsApp</h5>
            <a href="https://wa.me/6281286306290" target="_blank" class="btn btn-outline-success btn-sm">
              <i class="fab fa-whatsapp me-1"></i> Chat via WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>

    <!-- Google Maps Embed -->
    <div class="row justify-content-center mt-4">
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-3">
          <div class="card-body p-0">
            <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.765134618729!2d106.789!3d-6.173!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTAnMjIuOCJTIDEwNsKwNDcnMjAuNCJF!5e0!3m2!1sen!2sid!4v1610000000000!5m2!1sen!2sid" 
              width="100%" 
              height="300" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy">
            </iframe>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
