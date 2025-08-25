@extends('layouts.app')

@section('content')
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-primary">Tentang Kami</h2>
            <p class="text-muted">Ngabila Care & Ngabila Vaccine Center</p>
        </div>

        <div class="row justify-content-center align-items-center">
            <!-- Kolom Foto -->
            <div class="col-lg-4 mb-4 mb-lg-0 text-center">
                <img src="{{ asset('images/dr.ngabila.jpg') }}" 
                     alt="dr. Ngabila Salama" 
                     class="img-fluid rounded-3 shadow-sm" 
                     style="max-height: 400px; object-fit: cover;">
                <h5 class="mt-3 mb-0">dr. Ngabila Salama, MKM</h5>
                <small class="text-muted">Founder Ngabila Care & Vaccine Center</small>
            </div>

            <!-- Kolom Teks -->
            <div class="col-lg-8">
                <div class="card shadow-sm border-0 rounded-3">
                    <div class="card-body p-4 p-md-5">
                        <p><strong>Ngabila Care</strong> dan <strong>Ngabila Vaccine Center</strong> adalah inisiatif yang digagas oleh 
                           <strong>dr. Ngabila Salama, MKM</strong>, PNS di Pemerintahan Provinsi DKI Jakarta. Berdasarkan semangat 
                           <em>“Care for All, No One Left Behind”</em>, kami berkomitmen untuk menjangkau seluruh lapisan masyarakat 
                           dengan layanan kesehatan dan vaksinasi yang inklusif.</p>

                        <p>Kami telah bekerja sama dengan berbagai mitra — seperti Perdami Jaya dan RSUD Tamansari — 
                           untuk menyelenggarakan program kesehatan seperti pemeriksaan mata gratis dan vaksinasi HPV massal, 
                           dengan target pelayanan puluhan ribu dosis.</p>

                        <p>Saat ini, kami sedang mengembangkan <strong>Ngabila Care Indonesia</strong> sebagai badan hukum 
                           dan menerapkan teknologi inovatif seperti <strong>SMILE</strong>—sistem digital berbasis sensor 
                           untuk menjaga mutu distribusi vaksin di fasilitas kesehatan.</p>

                        <p class="mb-0">Bersama kami, kesehatan masyarakat menjadi prioritas. 
                           Karena semua berhak mendapatkan layanan prima.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
