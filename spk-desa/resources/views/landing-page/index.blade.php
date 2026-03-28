<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>SPK Bansos - Desa Bendelan</title>
  <meta name="description" content="Sistem Pendukung Keputusan Penerima Bantuan Sosial Desa Bendelan menggunakan metode Fuzzy AHP">
  <meta name="keywords" content="SPK, Bansos, Fuzzy AHP, Desa Bendelan, Sistem Pendukung Keputusan">

  <link href="{{ asset('assetslandingpage/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('assetslandingpage/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <link href="{{ asset('assetslandingpage/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('assetslandingpage/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('assetslandingpage/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('assetslandingpage/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">

  <link href="{{ asset('assetslandingpage/css/main.css') }}" rel="stylesheet">

  </head>

<body class="index-page">

  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center">
        <h1 class="sitename"><span>SPK</span> F-AHP <span>DESAKU</span></h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#hero" class="active">Beranda</a></li>
          <li><a href="#about">Profil Desa</a></li>
          <li><a href="#services">Kriteria</a></li>
          <li><a href="#features">Keunggulan</a></li>
          <li><a href="#pricing">Ambang Batas</a></li>
          <li class="dropdown"><a href="#"><span>Menu Sistem</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Login Admin</a></li>
              <li class="dropdown"><a href="#"><span>Data Master</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Data Warga</a></li>
                  <li><a href="#">Data Kriteria</a></li>
                  <li><a href="#">Bobot Pakar</a></li>
                </ul>
              </li>
              <li><a href="#">Hasil Perhitungan</a></li>
            </ul>
          </li>
          <li><a href="#contact">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

    <section id="hero" class="hero section light-background">

      <div class="container position-relative" data-aos="fade-up" data-aos-delay="100">
        <div class="row gy-5">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <h2>Sistem Penyeleksian Bantuan Sosial</h2>
            <p>Mewujudkan transparansi dan keadilan sosial di Desa Bendelan melalui sistem berbasis Fuzzy Analytical Hierarchy Process (F-AHP) untuk penentuan prioritas penerima bantuan yang lebih akurat.</p>
            <div class="d-flex">
              <a href="{{ route('login') }}" class="btn-get-started">Mulai Jelajahi</a>
              <a href="https://www.youtube.com/watch?v=Y7f98aduVJ8" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Cara Kerja Sistem</span></a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2">
            <img src="{{ asset('assetslandingpage/img/hero-img.png') }}" class="img-fluid" alt="Ilustrasi SPK">
          </div>
        </div>
      </div>

      <div class="icon-boxes position-relative" data-aos="fade-up" data-aos-delay="200">
        <div class="container position-relative">
          <div class="row gy-4 mt-5">

            <div class="col-xl-3 col-md-6">
              <div class="icon-box">
                <div class="icon"><i class="bi bi-easel"></i></div>
                <h4 class="title"><a href="" class="stretched-link">Transparan</a></h4>
              </div>
            </div><div class="col-xl-3 col-md-6">
              <div class="icon-box">
                <div class="icon"><i class="bi bi-gem"></i></div>
                <h4 class="title"><a href="" class="stretched-link">Objektif</a></h4>
              </div>
            </div><div class="col-xl-3 col-md-6">
              <div class="icon-box">
                <div class="icon"><i class="bi bi-geo-alt"></i></div>
                <h4 class="title"><a href="" class="stretched-link">Tepat Sasaran</a></h4>
              </div>
            </div><div class="col-xl-3 col-md-6">
              <div class="icon-box">
                <div class="icon"><i class="bi bi-command"></i></div>
                <h4 class="title"><a href="" class="stretched-link">Sistematis</a></h4>
              </div>
            </div></div>
        </div>
      </div>

    </section><section id="about" class="about section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p class="who-we-are">Tentang Sistem</p>
            <h3>Digitalisasi Layanan Desa Bendelan</h3>
            <p class="fst-italic">
              Sistem Pendukung Keputusan (SPK) ini dikembangkan untuk membantu pemerintah Desa Bendelan dalam menyeleksi calon penerima bantuan sosial secara adil dan transparan.
            </p>
            <ul>
              <li><i class="bi bi-check-circle"></i> <span>Menggunakan metode Fuzzy AHP untuk mengurangi subjektivitas penilaian.</span></li>
              <li><i class="bi bi-check-circle"></i> <span>Kriteria dan pembobotan telah divalidasi langsung oleh pakar perangkat desa.</span></li>
              <li><i class="bi bi-check-circle"></i> <span>Membantu memastikan bantuan didistribusikan kepada warga yang benar-benar membutuhkan berdasarkan data riil lapangan.</span></li>
            </ul>
            <a href="#" class="read-more"><span>Selengkapnya</span><i class="bi bi-arrow-right"></i></a>
          </div>

          <div class="col-lg-6 about-images" data-aos="fade-up" data-aos-delay="200">
            <div class="row gy-4">
              <div class="col-lg-6">
                <img src="{{ asset('assetslandingpage/img/about-company-1.jpg') }}" class="img-fluid" alt="">
              </div>
              <div class="col-lg-6">
                <div class="row gy-4">
                  <div class="col-lg-12">
                    <img src="{{ asset('assetslandingpage/img/about-company-2.jpg') }}" class="img-fluid" alt="">
                  </div>
                  <div class="col-lg-12">
                    <img src="{{ asset('assetslandingpage/img/about-company-3.jpg') }}" class="img-fluid" alt="">
                  </div>
                </div>
              </div>
            </div>

          </div>

        </div>

      </div>
    </section><section id="services" class="services section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Kriteria</h2>
        <div><span>Parameter Penilaian</span> <span class="description-title">Bansos</span></div>
      </div><div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item  position-relative">
              <div class="icon">
                <i class="bi bi-activity"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>C1 - Pendapatan</h3>
              </a>
              <p>Menilai total pendapatan kotor keluarga per bulan untuk mengukur kemampuan ekonomi dalam memenuhi kebutuhan dasar.</p>
            </div>
          </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-broadcast"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>C2 - Tanggungan</h3>
              </a>
              <p>Jumlah anggota keluarga yang belum bekerja atau masih dalam tanggungan kepala keluarga (anak usia sekolah/balita).</p>
            </div>
          </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-easel"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>C3 - Status Rumah</h3>
              </a>
              <p>Mengevaluasi kondisi kelayakan fisik tempat tinggal dan status kepemilikan rumah yang didiami warga.</p>
            </div>
          </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="400">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-bounding-box-circles"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>C4 - Aset</h3>
              </a>
              <p>Penilaian terhadap kepemilikan barang berharga atau kendaraan yang dapat menjadi indikator kemampuan ekonomi tambahan.</p>
            </div>
          </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-calendar4-week"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>C5 - Pekerjaan</h3>
              </a>
              <p>Status dan jenis pekerjaan utama dari kepala keluarga (misal: buruh tani, pekerja lepas, atau tidak bekerja).</p>
            </div>
          </div><div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-chat-square-text"></i>
              </div>
              <a href="#" class="stretched-link">
                <h3>C6 - Usia</h3>
              </a>
              <p>Prioritas tambahan berdasarkan usia kepala keluarga, terutama untuk memprioritaskan warga lanjut usia (lansia).</p>
            </div>
          </div></div>

      </div>

    </section><section id="features" class="features section light-background">

      <div class="container section-title" data-aos="fade-up">
        <h2>Metodologi</h2>
        <div><span>Keunggulan Metode</span> <span class="description-title">Fuzzy AHP</span></div>
      </div><div class="container">

        <div class="row gy-5 justify-content-between">

          <div class="col-xl-5" data-aos="zoom-out" data-aos-delay="100">
            <img src="{{ asset('assetslandingpage/assets/img//template/eStartup/features.svg') }}" class="img-fluid" alt="Ilustrasi Fitur">
          </div>

          <div class="col-xl-6 d-flex">
            <div class="row align-self-center gy-4">

              <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                <div class="feature-box d-flex align-items-center">
                  <i class="bi bi-check"></i>
                  <h3>Perhitungan Matematis Akurat</h3>
                </div>
              </div><div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-box d-flex align-items-center">
                  <i class="bi bi-check"></i>
                  <h3>Meminimalisir Subjektivitas</h3>
                </div>
              </div><div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                <div class="feature-box d-flex align-items-center">
                  <i class="bi bi-check"></i>
                  <h3>Bobot Tervalidasi Pakar</h3>
                </div>
              </div><div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                <div class="feature-box d-flex align-items-center">
                  <i class="bi bi-check"></i>
                  <h3>Ranking Kelayakan Otomatis</h3>
                </div>
              </div><div class="col-md-6" data-aos="fade-up" data-aos-delay="600">
                <div class="feature-box d-flex align-items-center">
                  <i class="bi bi-check"></i>
                  <h3>Filter Ambang Batas 65%</h3>
                </div>
              </div><div class="col-md-6" data-aos="fade-up" data-aos-delay="700">
                <div class="feature-box d-flex align-items-center">
                  <i class="bi bi-check"></i>
                  <h3>Keamanan Data Terpusat</h3>
                </div>
              </div></div>
          </div>

        </div>

      </div>

    </section><section id="pricing" class="pricing section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Hasil Kelayakan</h2>
        <div><span>Klasifikasi</span> <span class="description-title">Prioritas Penerima</span></div>
      </div><div class="container">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="100">
            <div class="pricing-tem">
              <h3 style="color: #20c997;">Tidak Layak</h3>
              <div class="price"><span>Skor</span> < 50<span>%</span></div>
              <div class="icon">
                <i class="bi bi-x-circle" style="color: #20c997;"></i>
              </div>
              <ul>
                <li>Pendapatan stabil</li>
                <li>Tidak ada tanggungan berat</li>
                <li>Aset memadai</li>
                <li class="na">Prioritas bansos</li>
                <li class="na">Pencairan dana</li>
              </ul>
              <a href="#" class="btn-buy">Lihat Detail</a>
            </div>
          </div><div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="200">
            <div class="pricing-tem">
              <h3 style="color: #0dcaf0;">Dipertimbangkan</h3>
              <div class="price"><span>Skor</span> 50-64<span>%</span></div>
              <div class="icon">
                <i class="bi bi-info-circle" style="color: #0dcaf0;"></i>
              </div>
              <ul>
                <li>Pendapatan cukup</li>
                <li>Ada tanggungan</li>
                <li>Kondisi rumah standar</li>
                <li>Membutuhkan verifikasi ulang</li>
                <li class="na">Pencairan dana otomatis</li>
              </ul>
              <a href="#" class="btn-buy">Lihat Detail</a>
            </div>
          </div><div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="300">
            <div class="pricing-tem">
              <span class="featured">Ambang Batas</span>
              <h3 style="color: #fd7e14;">Layak</h3>
              <div class="price"><span>Skor</span> 65-80<span>%</span></div>
              <div class="icon">
                <i class="bi bi-check-circle" style="color: #fd7e14;"></i>
              </div>
              <ul>
                <li>Pendapatan kurang</li>
                <li>Tanggungan tinggi</li>
                <li>Status rumah kurang layak</li>
                <li>Masuk daftar antrean bansos</li>
                <li>Prioritas kedua</li>
              </ul>
              <a href="#" class="btn-buy">Lihat Detail</a>
            </div>
          </div><div class="col-lg-3 col-md-6" data-aos="zoom-in" data-aos-delay="400">
            <div class="pricing-tem">
              <h3 style="color: #0d6efd;">Sangat Layak</h3>
              <div class="price"><span>Skor</span> > 80<span>%</span></div>
              <div class="icon">
                <i class="bi bi-star" style="color: #0d6efd;"></i>
              </div>
              <ul>
                <li>Pendapatan sangat rendah/nihil</li>
                <li>Lansia / banyak tanggungan</li>
                <li>Tidak memiliki aset berharga</li>
                <li>Kondisi tempat tinggal darurat</li>
                <li>Prioritas utama pencairan</li>
              </ul>
              <a href="#" class="btn-buy">Lihat Detail</a>
            </div>
          </div></div></div>

    </section><section id="faq" class="faq section light-background">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="content px-xl-5">
              <h3><span>Pertanyaan </span><strong>Sering Diajukan</strong></h3>
              <p>
                Informasi lebih lanjut mengenai cara kerja Sistem Pendukung Keputusan Bantuan Sosial (SPK Bansos) di Desa Bendelan.
              </p>
            </div>
          </div>

          <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">

            <div class="faq-container">
              <div class="faq-item faq-active">
                <h3><span class="num">1.</span> <span>Apa itu metode Fuzzy AHP yang digunakan sistem ini?</span></h3>
                <div class="faq-content">
                  <p>Fuzzy Analytical Hierarchy Process (F-AHP) adalah metode matematika yang menggabungkan logika fuzzy dengan AHP. Metode ini menangani ketidakpastian dalam pengambilan keputusan, sehingga pembobotan kriteria dari pakar desa menjadi lebih fleksibel dan akurat dibandingkan penilaian manual.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><div class="faq-item">
                <h3><span class="num">2.</span> <span>Siapa yang berwenang memasukkan data warga?</span></h3>
                <div class="faq-content">
                  <p>Proses input data warga dilakukan oleh Admin atau Perangkat Desa Bendelan yang ditunjuk, berdasarkan hasil survei lapangan dan data riil dari RT/RW setempat.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><div class="faq-item">
                <h3><span class="num">3.</span> <span>Berapa batas nilai agar warga dinyatakan layak menerima bansos?</span></h3>
                <div class="faq-content">
                  <p>Sistem menerapkan aturan ambang batas (threshold) sebesar 65%. Warga yang mendapatkan hasil perhitungan skor di atas 65% akan direkomendasikan sistem sebagai pihak yang layak diprioritaskan mendapat bantuan.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><div class="faq-item">
                <h3><span class="num">4.</span> <span>Apakah warga umum bisa melihat hasil perangkingan?</span></h3>
                <div class="faq-content">
                  <p>Saat ini akses detail perhitungan dan perangkingan hanya dapat diakses oleh Admin untuk keperluan validasi. Namun, warga dapat berkonsultasi langsung ke Kantor Desa terkait status kelayakan mereka.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div><div class="faq-item">
                <h3><span class="num">5.</span> <span>Bagaimana jika terjadi kesalahan pendataan kriteria warga?</span></h3>
                <div class="faq-content">
                  <p>Data yang telah diinput dapat diperbarui melalui menu Data Master oleh admin. Setelah diperbarui, sistem akan menghitung ulang dan menyesuaikan urutan ranking prioritas secara otomatis.</p>
                </div>
                <i class="faq-toggle bi bi-chevron-right"></i>
              </div></div>

          </div>
        </div>

      </div>

    </section><section id="contact" class="contact section">

      <div class="container section-title" data-aos="fade-up">
        <h2>Kontak</h2>
        <div><span>Pusat Bantuan</span> <span class="description-title">Desa Bendelan</span></div>
      </div><div class="container" data-aos="fade" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Alamat Kantor</h3>
                <p>Kantor Kepala Desa Bendelan, Jawa Timur</p>
              </div>
            </div><div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Telepon</h3>
                <p>+62 814-5505-7453</p>
              </div>
            </div><div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Desa</h3>
                <p>admin@bendelan.desa.id</p>
              </div>
            </div></div>

          <div class="col-lg-8">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Nama Lengkap" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Alamat Email" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subjek / Keperluan" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Tulis pesan pengaduan atau pertanyaan..." required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Memuat</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Pesan Anda telah berhasil dikirim. Terima kasih!</div>

                  <button type="submit">Kirim Pesan</button>
                </div>

              </div>
            </form>
          </div></div>

      </div>

    </section></main>

  <footer id="footer" class="footer light-background">

    <div class="container">
      <div class="copyright text-center ">
        <p>© 2026 <span>Hak Cipta</span> <strong class="px-1 sitename">Elisa Oktaviana</strong> <span>- Manajemen Informatika Polije</span></p>
      </div>
      <div class="social-links d-flex justify-content-center">
        <a href=""><i class="bi bi-twitter-x"></i></a>
        <a href=""><i class="bi bi-facebook"></i></a>
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-linkedin"></i></a>
      </div>
      <div class="credits">
        Desain awal oleh <a href="https://bootstrapmade.com/">BootstrapMade</a>
      </div>
    </div>

  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="{{ asset('assetslandingpage/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assetslandingpage/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('assetslandingpage/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('assetslandingpage/vendor/glightbox/js/glightbox.min.js') }}"></script>

  <script src="{{ asset('assetslandingpage/js/main.js') }}"></script>

</body>

</html>
