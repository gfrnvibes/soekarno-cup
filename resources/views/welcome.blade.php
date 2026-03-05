<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Soekarno Cup - Turnamen Sepak Bola Nasional</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Google+Sans:ital,opsz,wght@0,17..18,400..700;1,17..18,400..700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-pdi fixed-top shadow">
        <div class="container">
            <a class="navbar-brand fw-bold text-uppercase" href="#">
                <img src="{{ asset('logo-white.png') }}" alt="PDI" class="me-2 mb-1" width="180">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            @php
                $registrationPhase = isset($phases) ? $phases->firstWhere('phase_code', 'REGISTRATION_ACCOUNT') : null;
                $canRegister = $registrationPhase && now() <= $registrationPhase->end_date;
            @endphp
            @guest
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <div class="d-flex gap-2">
                        <a href="/admin/login" class="btn btn-outline-light px-4">Login</a>
                        @php
                            $registrationPhase = isset($phases) ? $phases->firstWhere('phase_code', 'REGISTRATION_ACCOUNT') : null;
                            $canRegister = $registrationPhase && now() <= $registrationPhase->end_date;
                        @endphp
                        @if ($canRegister)
                            <a href="/admin/register" class="btn btn-light text-danger fw-semibold px-4">Daftar Tim</a>
                        @endif
                    </div>
                </div>
            @endguest
            @auth
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <div class="d-flex gap-2">
                        <a href="/admin" class="btn btn-outline-light px-4">Dasbor</a>
                    </div>
                </div>
            @endauth
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section class="hero-section text-white d-flex align-items-center">
        <div class="container">
            <div class="row align-items-center">

                <div class="col-lg-6">
                    <h1 class="display-4 fw-bold">Turnamen Sepak Bola Nasional</h1>
                    <h2 class="fw-bold text-warning mb-3">SOEKARNO CUP</h2>
                    <p class="lead">
                        Diselenggarakan oleh Partai PDI Perjuangan sebagai ajang sportivitas,
                        persatuan, dan semangat nasionalisme anak bangsa.
                    </p>
                    @if ($canRegister)
                        <a href="/admin/register" class="btn btn-lg btn-light text-danger fw-bold mt-3 px-5">
                            Daftarkan Tim Sekarang
                        </a>
                    @else
                        <button class="btn btn-lg btn-light text-danger fw-bold mt-3 px-5" disabled>
                            Pendaftaran Tim Ditutup
                        </button>
                    @endif
                </div>

                {{-- <div class="col-lg-6 text-center mt-5 mt-lg-0 position-relative">
                    <img src="https://via.placeholder.com/400x500.png?text=Tokoh+PDI+(PNG)"
                        class="img-fluid hero-figure" alt="Tokoh PDI">

                    <img src="https://via.placeholder.com/150x100.png?text=Bendera+Indonesia" class="flag-1"
                        alt="Bendera Indonesia">

                    <img src="https://via.placeholder.com/200x150.png?text=Peta+Indonesia" class="map-indo"
                        alt="Peta Indonesia">
                </div> --}}

            </div>
        </div>
    </section>

    <!-- TIMELINE SECTION -->
    <!-- … bagian sebelumnya … -->

    @if (isset($phases) && $phases->isNotEmpty())
        <section class="timeline-section py-5">
            <div class="container">
                <h2 class="text-center fw-bold mb-4">Tahapan Kompetisi</h2>

                @php
                    $iconMap = [
                        'REGISTRATION_ACCOUNT' => 'bi-person-plus',
                        'DATA_COMPLETION' => 'bi-folder2-open',
                        'VERIFICATION_DATA' => 'bi-search',
                        'COMPETITION_REGISTRATION' => 'bi-trophy',
                        'REGISTRATION_APPROVAL' => 'bi-check-circle',
                    ];
                @endphp

                <div class="timeline-horizontal">
                    @foreach ($phases as $phase)
                        @php
                            // pilih ikon berdasarkan code, kalau tidak ada gunakan bendera
                            $icon = $iconMap[$phase->phase_code] ?? 'bi-flag';
                        @endphp

                        <div class="timeline-item">
                            <div class="timeline-icon">
                                <i class="bi {{ $icon }}"></i>
                            </div>
                            <div class="timeline-content">
                                <h5 class="fw-semibold">{{ $phase->phase_name }}</h5>
                                <small class="text-muted">
                                    {{ $phase->start_date->format('d M Y') }}
                                    – {{ $phase->end_date->format('d M Y') }}
                                </small>
                                @if ($phase->description)
                                    <p class="mt-2">{{ $phase->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- … bagian berikutnya … -->

    <!-- ABOUT SECTION -->
    <section class="py-5 bg-light">
        <div class="container text-center">
            <h1 class="fw-bold text-danger mb-4">Tentang Soekarno Cup</h1>
            <p class="mx-auto lead" style="max-width: 700px;">
                Soekarno Cup adalah turnamen sepak bola tingkat nasional yang bertujuan
                mempererat solidaritas, meningkatkan prestasi olahraga, serta membangun
                semangat gotong royong dan nasionalisme.
            </p>
        </div>
    </section>

    <!-- BENEFITS SECTION -->
    <section class="py-5 text-white bg-pdi">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-4">
                    <h3 class="fw-bold">⚽ Turnamen Nasional</h3>
                    <p class="lead">Kompetisi resmi dengan sistem pertandingan profesional.</p>
                </div>
                <div class="col-md-4">
                    <h3 class="fw-bold">🏆 Hadiah & Penghargaan</h3>
                    <p class="lead">Piala, sertifikat, dan penghargaan untuk tim terbaik.</p>
                </div>
                <div class="col-md-4">
                    <h3 class="fw-bold">
                        <img src="https://flagcdn.com/w40/id.png" alt="Bendera Indonesia" width="34" class="me-2">
                        Semangat Nasionalisme
                    </h3>
                    <p class="lead">Menyatukan pemuda Indonesia dalam sportivitas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="py-5 text-center">
        <div class="container">
            <h1 class="fw-bold text-danger mb-3">Siap Bertanding?</h1>
            <p class="mb-4 lead">Segera daftarkan tim terbaikmu dan jadilah juara Soekarno Cup!</p>
            @if ($canRegister)
                <a href="/admin/my-team" class="btn btn-danger btn-lg px-5">Daftar Sekarang</a>
            @else
                <button class="btn btn-danger btn-lg px-5" disabled>
                    Pendaftaran Tim Ditutup
                </button>
            @endif
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-dark text-white py-3 text-center">
        <small>© 2026 Soekarno Cup - Diselenggarakan oleh Partai PDI Perjuangan</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
