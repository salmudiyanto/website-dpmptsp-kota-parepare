<!DOCTYPE html>

<html lang="id">

<head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1.0" name="viewport" />
    <title>Portal DPMPTSP Kota Parepare</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Font Awesome for icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="{{ asset('portal-style.css') }}" />
</head>

<body>
    <div class="main-container">
        <!-- BEGIN: MainHeader -->
        <header class="d-flex align-items-center" style="margin-bottom: -4.5rem !important">
            <div class="d-flex align-items-center">
                <!-- Placeholder for Logo DPMPTSP Kota Parepare -->
                <img alt="Logo DPMPTSP" height="200" src="{{ asset('logo.png') }}" />
                <div class="header-logo-text">
                    DINAS PENANAMAN MODAL DAN<br />
                    PELAYANAN TERPADU SATU PINTU
                </div>
            </div>
        </header>
        <!-- END: MainHeader -->
        <!-- BEGIN: HeroSection -->
        <section>
            <h1 class="hero-heading">Selamat Datang di Portal<br />DPMPTSP Kota Parepare</h1>
            <p class="hero-subtext">
                Solusi layanan perizinan dan investasi yang mudah, cepat, transparan dan terintegrasi untuk mendukung
                kemajuan dan pertumbuhan Kota Parepare.
            </p>
            <div class="hero-slogan">
                Melayani Perizinan, Mendorong Investasi, Membangun Parepare
            </div>
        </section>
        <!-- END: HeroSection -->
        <!-- BEGIN: ServicesGrid -->
        <section class="card-grid row g-3"
            style="display: flex; flex-wrap: wrap; justify-content: center; margin-top: 4rem; padding-bottom: 3rem;">
            <!-- Card 1 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-blue">
                    <i class="fas fa-university"></i>
                </div>
                <h3 class="card-title">Website DPMPTSP</h3>
                <p class="card-text">Informasi resmi seputar DPMPTSP Kota Parepare</p>
                <a class="btn-circle" href="{{ route('home') }}"><i
                        class="fas fa-arrow-right"></i></a>
            </div>
            <!-- Card 2 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-green">
                    <i class="fas fa-file-signature"></i>
                </div>
                <h3 class="card-title">Perizinan Nonberusaha (La-SIAP)</h3>
                <p class="card-text">Layanan perizinan untuk kebutuhan non berusaha melalui La-SIAP</p>
                <a class="btn-circle" href="https://dpmptsp.pareparekota.go.id/pare_skpd/member/"
                    style="color: #1e8449; border-color: #1e8449;"><i class="fas fa-arrow-right"></i></a>
            </div>
            <!-- Card 3 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-orange">
                    <span style="color: white; font-weight: bold; font-size: 1.5rem;">OSS</span>
                </div>
                <h3 class="card-title" style="color: #d68910;">Perizinan Berusaha (OSS)</h3>
                <p class="card-text">Layanan perizinan berusaha terintegrasi melalui sistem OSS</p>
                <a class="btn-circle" href="https://oss.go.id/id" style="color: #d68910; border-color: #d68910;"><i
                        class="fas fa-arrow-right"></i></a>
            </div>
            <!-- Card 4 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-purple">
                    <i class="fas fa-building"></i>
                </div>
                <h3 class="card-title" style="color: #6c3483;">Persetujuan Bangunan Gedung (PBG)</h3>
                <p class="card-text">Layanan perizinan Persetujuan Bangunan Gedung</p>
                <a class="btn-circle" href="https://simbg.pu.go.id/" style="color: #6c3483; border-color: #6c3483;"><i
                        class="fas fa-arrow-right"></i></a>
            </div>
            <!-- Card 4 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-darkblue">
                    <i class="fas fa-book"></i>
                </div>
                <h3 class="card-title" style="color: #154360;">MPP Digital</h3>
                <p class="card-text">Aplikasi Mal Pelayanan Publik Digital</p>
                <a class="btn-circle" href="https://play.google.com/store/apps/details?id=com.mppdigital.app" style="color: #154360; border-color: #154360;"><i
                        class="fas fa-arrow-right"></i></a>
            </div>
            <!-- Card 5 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-cyan">
                    <i class="fas fa-search"></i>
                </div>
                <h3 class="card-title" style="color: #117a65;">Lacak Perizinan</h3>
                <p class="card-text">Lacak dan pantau status permohonan perizinan Anda secara online</p>
                <a class="btn-circle" href="{{ route('lacak-perizinan') }}"
                    style="color: #117a65; border-color: #117a65;"><i class="fas fa-arrow-right"></i></a>
            </div>
            <!-- Card 6 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-red">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <h3 class="card-title" style="color: #cb4335;">Persyaratan Izin</h3>
                <p class="card-text">Informasi lengkap persyaratan perizinan sesuai jenis layanan</p>
                <a class="btn-circle" href="{{ route('alur-perizinan') }}"
                    style="color: #cb4335; border-color: #cb4335;"><i class="fas fa-arrow-right"></i></a>
            </div>
            <!-- Card 7 -->
            <div class="service-card col-12 col-sm-6 col-md-4 col-lg" style="width: auto; min-width: 0;">
                <div class="icon-circle bg-icon-darkblue">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="card-title" style="color: #154360;">Kontak dan Aduan</h3>
                <p class="card-text">Hubungi kami atau sampaikan aduan dan masukan Anda</p>
                <a class="btn-circle" href="{{ route('pengaduan') }}"
                    style="color: #154360; border-color: #154360;"><i class="fas fa-arrow-right"></i></a>
            </div>
        </section>
        <!-- END: ServicesGrid -->
    </div>
    <!-- BEGIN: Footer -->
    <footer>
        <div>#TerbaikSejahteraMaju</div>
        <div><i class="far fa-copyright"></i> DPMPTSP Kota Parepare</div>
    </footer>
    <!-- END: Footer -->
    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
