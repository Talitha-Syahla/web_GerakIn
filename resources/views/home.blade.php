<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>GerakIn | Homepage</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins';
    }

    body {
      background: #ffffff;
      color: #333;
      margin: 0 auto;
      line-height: 1.6;
      padding-top: 65px;
      width: 100%;
    }

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding-inline: 2rem;
      width: 100%;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000; /* pastikan muncul di atas konten lain */
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      box-shadow: 0 6px 20px rgba(242, 114, 25, 0.1); /* Lebih natural */
      border-bottom: 1.5px solid rgba(242, 114, 25, 0.15);
      background-color: white;
      height: 80px;
    }

    header img.logo {
      height: 60px;
    }

    nav {
      display: flex;
      align-items: center;
      gap: 1.5rem;
    }

    nav a {
      text-decoration: none;
      color: black;
      font-weight: 500;
      font-size: 0.90rem;
      line-height: 1;
      position: relative;
    }

    nav a.active {
      color: #F68026;
    }

    nav a.active::after {
      content: '';
      position: absolute;
      bottom: -6px;
      left: 0;
      width: 100%;
      height: 2px;
      background: #F68026;
    }

    nav img {
      height: 30px;
    }

    .nav-icon svg {
      width: 24px;
      height: 24px;
      vertical-align: middle;
    }

    .avatar {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
    }

    .hero {
      padding: 4rem 0;
      width: 100%;
      width: 100%;
      max-width: 1100px;
      margin-left: auto;
      margin-right: auto;
    }

    .hero-inner {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .hero-text {
      max-width: 500px;
    }

    .hero-text h1 {
      font-size: 1.8rem;
      line-height: 1.3;
      margin-bottom: 1rem;
    }

    .hero-text span {
      color: #F68026;
    }

    .hero-text p {
      margin-bottom: 1.5rem;
      color: #555;
    }

    .hero-text button {
      padding: .55rem 1.5rem;
      background: #F68026;
      border: 1.5px solid #F27219;
      border-radius: 30px;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
    }

    .hero-text button:hover {
      background-color: white;
      border: 1.5px solid #F27219;
      color: #F27219;
    }

    .section-title {
      text-align: center;
      padding: 2rem 1rem;
      padding-top: 21px;
    }

    .section-title h2 span {
      color: #F68026;
      font-size: 22px;
      line-height: 1.4;
    }

    .features {
      padding: 2rem 0;
      padding-top: 0.2rem;
    }

    .feature-list {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 2rem;
      padding-bottom: 2rem;
    }

    .feature-box {
      background: #fff;
      border-radius: 16px;
      padding: 1rem;
      text-align: center;
      width: 200px;
      transition: transform 0.3s ease;
    }

    .feature-box img {
      width: 38px;
      height: 38px;
      margin-bottom: 1rem;
    }

    .feature-box h4 {
      font-size: 0.90rem;
      font-weight: 700;
      margin-bottom: 0.5rem;
    }

    .feature-box p {
      font-size: 0.80rem;      
      line-height: 1.4;
      color: #333;
      text-align: justify;
    }

    /* Hover effect */
    .feature-box:hover {
      transform: translateY(-5px);
    }

    /* Warna shadow lembut per box */
    .feature-box.orange {
      box-shadow: 0 8px 18px rgba(242, 114, 25, 0.15);
    }

    .feature-box.blue {
      box-shadow: 0 8px 18px rgba(44, 161, 250, 0.15);
    }

    .feature-box.green {
      box-shadow: 0 8px 18px rgba(38, 189, 143, 0.15);
    }

    .feature-box.yellow {
      box-shadow: 0 8px 18px rgba(255, 194, 48, 0.15);
    }

    .steps {
      background: #FFF2E6;
      padding: 4rem 0;
      width: 100%;
      font-family: 'Poppins';
    }

    .steps-content {
      display: flex;
      align-items: center;
      gap: 30px; 
      margin: 0 auto;
      width: 1000px;
      max-width: 1200px;
      margin-left: auto;
      margin-right: auto;
    }

    .steps-image {
      flex: 0 0 45%; 
      display: flex;
      justify-content: center;
    }

    .steps-text {
      flex: 1;
      font-size: 0.85rem;
      line-height: 1.2;
      width: 480px;
      max-width: 700px;
    }

    .steps-text p {
      flex: 1;
      font-size: 0.85rem;
      line-height: 1.3;
      text-align: justify;
      width: 480px;
      max-width: 700px;
    }

    .steps-image img {
      max-width: 100%;
      height: auto;
    }

    .steps h2 {
      font-weight: 700;
      font-size: 1.3rem;
      line-height: 1.5;
      margin-bottom: 10px;
      width: 480px;
      max-width: 700px;
    }

    .steps h2 .highlight-orange {
      color: #F27219;
    }

    .steps h2 .highlight-black {
      color: #000;
    }

    .step {
      display: flex;
      align-items: flex-start;
      margin: 1rem 0;
      margin-bottom: 20px;
      gap: 15px;
      text-align: justify;
      font-family: 'Poppins';
      font-size: 0.85rem;      
      line-height: 1.4;
      width: 480px;
      max-width: 700px;
    }

    .step p{
      text-align: justify;
      font-family: 'Poppins';
      font-size: 0.80rem;      
      line-height: 1.4;
    }

    .step-number {
      background-color: #F27219;
      color: white;
      font-weight: bold;
      border-radius: 50%;
      width: 30px;
      height: 30px;
      text-align: center;
      line-height: 30px;
      font-size: 12px;
      flex-shrink: 0;
    }

    .summary-section {
      padding: 4rem 0;
      background: #fff;
      max-height: 500px;
      height: 400px;
      width: 100%;
      max-width: 1100px;
      margin-left: auto;
      margin-right: auto;
      margin-bottom: 0;
      align-items: center;
    }

    .summary-container {
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 2rem;
      margin-bottom: 0;
    }

    .summary-text {
      flex: 1;
      min-width: 280px;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    .summary-text h2 {
      font-size: 1.3rem;
      line-height: 1.5;
      margin-bottom: 1rem;
    }

    .summary-text p {
      color: #333;
      margin-bottom: 1rem;
      text-align: justify;
      width: 110%;
      max-width: 200%;
    }

    .summary-img {
      flex: 1;
      width: 80%;
      max-width: 100%;
    }

    .summary-img img {
      display: block;
      margin-left: auto;
      margin-right: 45;
      max-width: 100%;
      width: 60%;
      height: auto;
      justify-items: right;
    }

    .summary-text button {
      background: none;
      border: 1.5px solid #F68026;
      color: #F68026;
      padding: .5rem 1rem;
      border-radius: 20px;
      font-weight: bold;
      cursor: pointer;
    }

    .summary-text button:hover{
      background: #F68026;
      border: 1.5px solid #F68026;
      border-radius: 30px;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
    }

    .reminder-section {
      position: relative;
      background: #FFF2E6;
      width: 950px;
      max-width: 1200px;
      padding: 4rem 2rem;
      margin-top: 4rem;
      clip-path: polygon(0 15%, 100% 0, 100% 100%, 0% 100%);
      border-radius: 30px;
      margin-left: auto;
      margin-right: auto;
      height: 400px;
      max-height: 700px;
    }

    .reminder-box {
      margin: 4rem auto;            /* biar center */
      padding: 3rem 2rem;
      background: #FFF2E6;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
      overflow: hidden;             /* penting kalau ada isi yang keluar */
      position: relative;
    }

    .reminder-container {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      align-items: center;
      justify-content: space-between;
      flex-wrap: wrap;
      gap: 2rem;
    }

    .reminder-text {
      flex: 1;
      min-width: 280px;
    }

    .reminder-text h3 {
      font-size: 1.3rem;
      line-height: 1.5;
      color: #000000;
    }

    .reminder-text p {
      font-size: 1rem;
      color: #333;
      margin-bottom: 1rem;
    }

    .reminder-text span {
      font-weight: bold;
      color: #F68026;
    }

    .reminder-text button {
      margin-top: 30px;
      background: white;
      border: 1.5px solid #F68026;
      color: #F68026;
      padding: .5rem 1rem;
      border-radius: 20px;
      font-weight: bold;
      cursor: pointer;
    }

    .reminder-text button:hover {
      background: #F68026;
      border: 1.5px solid #F68026;
      border-radius: 30px;
      color: #fff;
      font-weight: bold;
      cursor: pointer;
    }

    .reminder-image {
      flex: 1;
      display: flex;
      justify-content: center;
    }

    .reminder-image img {
      max-width: 500px;
      width: 450px;
      height: auto;
    }

    @media (max-width: 768px) {
      .reminder-container {
        flex-direction: column;
        text-align: center;
      }

      .reminder-text button {
        margin-top: 1rem;
      }
    }

    .footer {
      background: #FFF2E6;
      padding: 0.75rem 2rem;
      margin-top: 2rem;
      height: auto;
    }

    .footer-content {
      max-width: 1200px;
      margin: 0 auto;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .footer-content img {
      height: 55px; /* samain kayak header */
    }

    .footer-content p {
      font-size: 0.8rem;
      color: #333;
    }

    img {
      max-width: 100%;
      height: auto;
    }

    img.home1 {
      width: 45%;
      height: 10;
    }

    .hamburger {
  display: none;
  font-size: 1.5rem;
  background: none;
  border: none;
  cursor: pointer;
}

@media (max-width: 768px) {
  .hamburger {
    display: block;
    position: absolute;
    right: 2rem;
    top: 1.5rem;
    z-index: 2000;
  }

  nav {
    display: none;
    flex-direction: column;
    background: white;
    position: absolute;
    top: 80px;
    right: 0;
    width: 100%;
    padding: 1rem 2rem;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
  }

  nav.show {
    display: flex;
  }

  nav a {
    padding: 0.5rem 0;
  }
}

    /* untuk responsif penuh */
    /* Responsif untuk tablet dan mobile */
@media (max-width: 1024px) {
  .hero,
  .steps,
  .summary-section,
  .reminder-section {
    padding: 2rem 1rem;
    width: 100%;
  }

  .hero-inner,
  .steps-content,
  .summary-container,
  .reminder-container {
    flex-direction: column;
    text-align: center;
    align-items: center;
  }

  .hero-text,
  .steps-text,
  .summary-text,
  .reminder-text {
    width: 100%;
    max-width: 100%;
    text-align: center;
  }

  .hero-text h1,
  .summary-text h2,
  .steps-text h2,
  .reminder-text h3 {
    font-size: 1.3rem;
  }

  .hero-text p,
  .steps-text p,
  .summary-text p,
  .reminder-text p {
    font-size: 0.9rem;
  }

  .hero img.home1,
  .steps-image img,
  .summary-img img,
  .reminder-image img {
    width: 70%;
    max-width: 300px;
  }

  .feature-list {
    flex-wrap: wrap;
    justify-content: center;
    gap: 1rem;
  }

  .feature-box {
    width: 100%;
    max-width: 300px;
  }

  .step {
    width: 100%;
    flex-direction: row;
    text-align: left;
  }

  .step-number {
    width: 30px;
    height: 30px;
    line-height: 30px;
    font-size: 12px;
  }

  .nav-icon img {
    height: 28px;
  }

  header {
    flex-direction: column;
    align-items: center;
    height: auto;
    padding: 1rem;
    gap: 0.5rem;
  }

  nav {
    flex-wrap: wrap;
    justify-content: center;
    gap: 1rem;
  }
}

@media (max-width: 600px) {
  .hero-text h1,
  .summary-text h2,
  .steps-text h2,
  .reminder-text h3 {
    font-size: 1.1rem;
  }

  nav a {
    font-size: 0.8rem;
  }

  .logo {
    height: 48px;
  }

  .footer-content {
    flex-direction: column;
    gap: 1rem;
    text-align: center;
  }

  .reminder-section {
    clip-path: none;
    border-radius: 0;
    padding: 2rem 1rem;
  }
}


  </style>
</head>
<body>
  <header>
    <img src="{{ asset('images/Logo.png') }}" class="logo" >
    <button class="hamburger" onclick="toggleMenu()">
      &#9776;
    </button>

    <nav>
      <a href="/home" class="active">Home</a>
      <a href="/latihan">Latihan</a>
      <a href="/progres">Progres</a>
      <a href="/profil" class="nav-icon">
      @php
    $user = auth()->user();
    $avatar = $user && $user->gender === 'Perempuan'
        ? asset('images/ava-cewe.png')
        : asset('images/ava-cowo.png');
@endphp

<img src="{{ $avatar }}" alt="Foto Profil">

      </a>
    </nav>
  </header>

  <section class="hero">
    <div class="container">
      <div class="hero-inner">
        <div class="hero-text">
          <h1>Bangun Kebiasaan Sehat Bersama <span>GerakIn</span></h1>
          <p>Mulailah perjalanan sehatmu bersama GerakIn. Ikuti program latihan 7 hari, catat denyut jantung, dan lihat progres kebugaranmu secara langsung</p>
          <button onclick="window.location.href='{{ url('/latihan') }}'">
              Mulai Latihan
          </button>
        </div>
        <img src="{{ asset('images/h1.png') }}" class="home1" />
      </div>
    </div>
  </section>

  <section class="section-title">
    <h2>
      Semua Yang Kamu Butuhkan <br>Untuk
      <span>Mulai Bergerak</span>
    </h2>
  </section>

  <section class="features">
    <div class="container">
      <div class="feature-list">

        <div class="feature-box orange">
          <img src="{{ asset('images/icon-f1.png') }}" alt="Latihan">
          <h4>Latihan & <br>Pengukuran BMI</h4>
          <p>Ikuti program latihan 7 hari mulai dari pemanasan, inti, hingga pendinginan. Cek juga BMI-mu ya!</p>
        </div>

        <div class="feature-box blue">
          <img src="{{ asset('images/icon-f2.png') }}" alt="Denyut Jantung">
          <h4>Catat Denyut <br>Jantung</h4>
          <p>Setelah latihan inti, catat denyut jantungmu untuk pantau perkembangan kebugaranmu.</p>
        </div>

        <div class="feature-box green">
          <img src="{{ asset('images/icon-f3.png') }}" alt="Progres">
          <h4>Pantau Progres <br>& BMI<br></h4>
          <p>Di hari ke-7, GerakIn akan menampilkan hasil BMI, VO₂Max, dan kategori kebugaranmu.</p>
        </div>

        <div class="feature-box yellow">
          <img src="{{ asset('images/icon-f4.png') }}" alt="Reminder">
          <h4>Reminder<br><br></h4>
          <p>Aktifkan pengingat harian agar latihanmu tetap konsisten dan nggak kelewat!</p>
        </div>

      </div>
    </div>
  </section>

  <section class="steps">
  <div class="container">
    <div class="steps-content">
      <!-- Gambar di sebelah kiri -->
      <div class="steps-image">
        <img src="{{ asset('images/h2.png') }}">
      </div>

      <!-- Konten teks di sebelah kanan -->
      <div class="steps-text">
        <h2>
          <span class="highlight-orange">Latihan Teratur</span>,
          <span class="highlight-black">Hasil Terukur</span><br>
          <span class="highlight-black">Dilengkapi dengan</span>
          <span class="highlight-orange"> Pengukuran BMI!</span>
        </h2>
        <p>
          Kami bantu kamu tetap aktif dan konsisten. Ikuti langkah mudah berikut
          untuk memulai program latihan 7 harimu dan pantau kebugaran dengan jelas.
        </p>

        <div class="step">
          <div class="step-number">1</div>
          <div>
            <strong>Mulai Hari Pertama</strong><br>
            Ikuti program latihan 7 hari yang sudah dirancang dengan sesi pemanasan,
            latihan inti, dan pendinginan untuk setiap harinya.
          </div>
        </div>
        <div class="step">
          <div class="step-number">2</div>
          <div>
            <strong>Ikuti Panduan Gerakan</strong><br>
            Tonton video untuk setiap latihannya. Gerakan disesuaikan dengan waktu yang jelas.
          </div>
        </div>
        <div class="step">
          <div class="step-number">3</div>
          <div>
            <strong>Catat Denyut Jantung</strong><br>
            Setelah latihan inti, ukur denyut jantungmu dan input. Nantinya inputanmu pada hari terakhir
            akan digunakan untuk menghitung VO₂max.
          </div>
        </div>
        <div class="step">
          <div class="step-number">4</div>
          <div>
            <strong>Cek BMI & Progres Akhir</strong><br>
            Berdasarkan data pribadi yang kamu inputkan di awal, akan dihitung untuk BMI. Selain itu,
            setiap 7 hari latihan Gerakan akan menampilkan VO₂max dan progres kebugaranmu.
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

  <section class="summary-section">
  <div class="container summary-container">
    <div class="summary-text">
      <h2>
        Catat<span style="color:#F68026; font-weight:bold;"> Denyut Jantungmu,</span><br>
        Pantau Progres & Cek <span style="color:#F68026; font-weight:bold;">BMI Secara <br>Otomatis!</span>
      </h2>
      <p>
        Mulai latihan harianmu sekarang dan catat denyut jantung setiap selesai latihan inti.
        Kami bantu hitung estimasi VO<sub>2</sub>Max kamu di hari ke-7, dan tampilkan progres kebugaranmu
        dalam grafik sederhana. Jangan lupa cek BMI untuk tahu seberapa sehat berat badanmu!
      </p>
      <button onclick="window.location.href='{{ url('/catat-latihan-pertama') }}'">
          Catat Latihan Pertama
      </button>
    </div>
    <div class="summary-img">
      <img src="{{ asset('images/h3.png') }}">
    </div>
  </div>
</section>

  <section class="reminder-section">
    <div class="reminder-container">
      <div class="reminder-image">
        <img src="{{ asset('images/h4.png') }}" alt="Reminder">
      </div>
      <div class="reminder-text">
        <h3>Kamu belum mengaktifkan <br>reminder nih</h3>
        <h3>Yuk, <span style="color:#F68026;">aktifkan reminder</span><br> supaya nggak lupa!</h3>
        <button onclick="window.location.href='{{ url('/aktifkan-sekarang') }}'">
            Aktifkan Sekarang
        </button>
      </div>
    </div>
  </section>

  <footer class="footer">
    <div class="footer-content">
      <img src="{{ asset('images/Logo.png') }}" alt="GerakIn Logo">
      <p>&copy; 2025 GerakIn. All rights reserved</p>
    </div>
  </footer>

  <script>
    function toggleMenu() {
      document.querySelector('nav').classList.toggle('show');
    }
  </script>

</body>
</html>