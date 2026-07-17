@extends('layouts.app')

@section('content')

<div class="text-center mb-5">

    <h1 class="fw-bold">
        Hubungi Kami
    </h1>

    <p class="text-muted">
        Kami siap membantu kebutuhan Anda.
    </p>

</div>

<div class="row g-4">

    <!-- Informasi Kontak -->
    <div class="col-lg-5">

        <div class="card shadow-sm h-100">

            <div class="card-body">

                <h3 class="fw-bold text-warning mb-4">
                    Informasi Kontak
                </h3>

                <p>
                    📍 <strong>Alamat</strong><br>
                    Dusun 1, Kec. Nalumsari, Kabupaten Jepara, Jawa Tengah
                </p>

                <p>
                    📱 <strong>WhatsApp</strong><br>

                    <a href="https://wa.me/6281234567890"
                       target="_blank"
                       class="text-decoration-none">

                        0812-3456-7890

                    </a>
                </p>

                <p>
                    📧 <strong>Email</strong><br>
                    zulfiekacollection@gmail.com
                </p>

                <p>
                    🕒 <strong>Jam Operasional</strong><br>
                    Senin - Sabtu<br>
                    08.00 - 17.00 WIB
                </p>

            </div>

        </div>

    </div>

    <!-- Google Maps -->
    <div class="col-lg-7">

        <div class="card shadow-sm">

            <div class="card-body p-0">

                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d247.63848226537604!2d110.7782148400657!3d-6.743522280392368!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sid!2sid!4v1780726682069!5m2!1sid!2sid"
                    width="100%"
                    height="400"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy">
                </iframe>

            </div>

        </div>

    </div>

</div>

@endsection