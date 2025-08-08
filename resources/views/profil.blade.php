<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profil - GerakIn</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Poppins';
    }

    body {
      min-height: 100vh;
      padding: 0;
      margin: 0;
    }

    header {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      z-index: 1000;
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem 2rem;
      box-shadow: 0 6px 20px rgba(242, 114, 25, 0.1);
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

    nav img {
      height: 30px;
    }

    .nav-icon svg {
      width: 24px;
      height: 24px;
      vertical-align: middle;
      color: #F68026;
    }

    .avatar {
      width: 100px;
      height: 100px;
      object-fit: cover;
      border-radius: 50%;
    }

    .hero-section {
      width: 100%;
      height: 350px;
      background-image: url('/images/pro1.png'); /* Sesuaikan path */
      background-size: cover;
      background-position: center;
      margin-top: 80px;
      position: relative;
      z-index: 0;
    }

    .overlay {
      width: 100%;
      height: 100%;
      background-color: rgba(255, 255, 255, 0);
      position: absolute;
      top: 0;
      left: 0;
    }

    .profile-container {
      display: flex;
      justify-content: center;
      align-items: flex-start; 
      gap: 2rem;
      margin: -240px auto 2rem auto;
      max-width: 1200px;
      padding: 0 2rem;
    }

    .profile-card {
      max-width: 700px;
      width: 370px;
      background-color: #FFF2E6;
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
      text-align: center;
      position: relative;
      z-index: 10;
    }

    .profile-image img {
      width: 85px;
      height: 85px;
      border-radius: 50%;
      object-fit: cover;
      margin-bottom: 0;
    }

    .profile-name {
      font-size: 1.3rem;
      font-weight: 700;
      margin-bottom: 0.75rem;
    }

    .profile-section-title {
      display: flex;
      align-items: center;
      justify-content: flex-start;
      gap: 0.5rem;
      font-size: 1rem;
      font-weight: 600;
      color: #F26E21;
      padding-bottom: 0.5rem;
      padding-top: 0;
      border-bottom: 1.5px solid #F26E21;
      margin-bottom: 1rem;
    }

    .icon-inline {
      align-items: left;
      width: 18px;
      height: 18px;
      vertical-align: middle;
      margin-right: 6px;
    }

    .profile-info-grid {
      display: flex;
      justify-content: space-between;
      gap: 0.7rem;
      margin-top: 1rem;
      flex-wrap: wrap;
    }

    .profile-column {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 1.2rem;
      padding: 0;
    }

    .info-block {
      display: flex;
      flex-direction: column;
      align-items: flex-start;
    }

    .label-with-icon {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }

    .label-with-icon span {
      font-size: 0.80rem;
      font-weight: 700;
    }

    .icon-info {
      width: 20px;
      height: 20px;
    }

    .label {
      font-weight: bold;
      color: #000;
    }

    .value {
      font-size: 0.70rem;
      color: #333;
      margin-top: 0.2rem;
      text-align: justify;
    }

    .edit-btn {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 4px;
      background-color: #F68026;
      color: white;
      font-weight: 550;
      font-size: 0.80rem;
      border: 1.5px solid #F68026;
      border-radius: 30px;
      padding: 0.35rem;
      cursor: pointer;
      width: 100%;
      margin-top: 1rem;
      margin-bottom: 1rem;
      transition: background-color 0.3s;
    }

    .edit-btn:hover{
      background-color: #ffffff;
      border: 1.5px solid #F68026;
      color: #F68026;
    }

    .edit-btn:hover img {
      filter: invert(53%) sepia(79%) saturate(634%) hue-rotate(345deg) brightness(94%) contrast(92%);
      transition: filter 0.3s;
    }

    .logout-btn {
      background: white;
      border: 1.5px solid #F68026;
      color: #F68026;
      border-radius: 30px;
      padding: 0.35rem;
      font-weight: 550;
      font-size: 0.80rem;
      width: 100%;
      transition: all 0.4s;
    }

    .logout-btn:hover {
      background-color: #F68026;
      border: 1.5px solid #ffffff;
      color: #ffffff;
    }

    .logout-btn:hover img {
      filter: brightness(0) invert(1);
      transition: all 0.4s;
    }

    .reminder-card {
      flex: 1;
      max-width: 370px;
      background-color: #FFF2E6;
      padding: 2rem;
      padding: auto;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
      min-height: 250px;
      z-index: 10;
      position: relative;
      margin-top: 3.5rem;
    }

    .switch {
      position: relative;
      display: inline-block;
      width: 52px;
      height: 24px;
    }

    .switch input {
      opacity: 0;
      width: 0;
      height: 0;
    }

    .slider {
      position: absolute;
      cursor: pointer;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background-color: #ccc;
      transition: .4s;
      border-radius: 24px;
    }

    .slider:before {
      position: absolute;
      content: "";
      height: 18px;
      width: 18px;
      left: 3px;
      bottom: 3px;
      background-color: white;
      transition: .4s;
      border-radius: 50%;
    }

    input:checked + .slider {
      background-color: #47B885;
    }

    input:checked + .slider:before {
      transform: translateX(26px);
    }

    .weekly-progress-card {
      background-color: #FFF2E6;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
      padding: 2rem;
      font-family: 'Poppins', sans-serif;
      margin-top: 0.75rem;
      max-width: 100%;
    }

    .progress-title {
      color: #F2630A;
      font-weight: 600;
      font-size: 0.95rem;
      margin-bottom: 0.3rem;
    }

    .progress-divider {
      border: none;
      border-top: 2px solid #F2630A;
      width: 100%;
      margin-bottom: 0.75rem;
    }

    .progress-row {
      display: flex;
      align-items: center;
      margin-bottom: 0.5rem;
      margin-top: 0.75rem;
      flex-wrap: wrap;
      font-size: 0.80rem;
    }

    .progress-text {
      font-size: 0.80rem;
      color: #000;
    }

    .progress-bold {
      font-weight: 700;
      font-size: 0.80rem;
      color: #000;
      margin-right: auto;
    }

    .progress-date {
      font-size: 0.70rem;
      color: #2b2b2b;
      margin-right: 0.3rem;
    }

    .progress-calendar {
      width: 14px;
      height: 14px;
    }

    .progress-btn-group {
      display: flex;
      gap: 1rem;
      justify-content: center;
      margin-top: 1.5rem;
    }

    .btn-start, .btn-result {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 0.5rem;
      font-size: 0.80rem;
      font-weight: 550;
      border-radius: 30px;
      flex: 1;
      cursor: pointer;
      min-width: 130px;
      padding: 0.35rem;
      border: 1.5px;
    }

    .btn-start {
      background-color: #F68026;
      color: white;
      border: 1.5px solid #F68026;
      transition: background-color 0.4s;
    }

    .btn-start:hover {
      background-color: #ffffff;
      border: 1.5px solid #F68026;
      color: #F68026;
    }

    .btn-start:hover img {
      filter: invert(53%) sepia(79%) saturate(634%) hue-rotate(345deg) brightness(94%) contrast(92%);
      transition: filter 0.3s;
    }

    .btn-result {
      background-color: #ffffff;
      color: #F68026;
      border: 1.5px solid #F68026;
      transition: background-color 0.4s;
    }

    .btn-result:hover {
      background-color: #F68026;
      color: white;
      border: 1.5px solid #F68026;
    }

    .btn-result:hover img {
      filter: brightness(0) invert(1);
      transition: all 0.4s;
    }

    .right-cards {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
      max-width: 370px;
      flex: 1;
      margin-top: 0;
    }

    .quote-card {
      background-color: #FFF2E6; 
      padding: 1.6rem;
      border-radius: 10px;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.18);
      text-align: center;
      place-items: center;
      font-style: italic;
      color: #F2630A;
      font-weight: 600;
      font-size: 0.80rem;
      margin-top: 2.1rem;
      max-width: 700px;
      width: 370px;
      height: 90px;
    }

    .footer {
      background: #FFF2E6;
      padding: 0.75rem 2rem;
      height: auto;
      clear: both;
      margin-top: 3rem;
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
      height: 55px;
    }

    .footer-content p {
      font-size: 0.8rem;
      color: #333;
    }

    /* EDIT DATA DIRI */

    body.modal-open {
      overflow: hidden;
    }

    .modal {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      background-color: rgba(0,0,0,0.5); /* hitam transparan */
      display: flex;
      justify-content: center;
      align-items: center;
      z-index: 10000;
    }

    .modal-content {
      background: white;
      width: 90%;
      max-width: 500px;
      max-height: 90vh; /* ✅ batasi tinggi popup */
      overflow-y: auto; /* ✅ isi modal bisa discroll */
      padding: 2rem;
      position: relative;
    }

    .close {
      position: absolute;
      top: 1rem;
      right: 1rem;
      font-size: 1.5rem;
      font-weight: light;
      color: #333;
      cursor: pointer;
    }

    .close:hover {
      color: #F68026;
      cursor: pointer;
    }

    .modal-title {
      font-weight: 700;
      color: #F68026;
      filter: invert(53%) sepia(79%) saturate(634%) hue-rotate(345deg) brightness(94%) contrast(92%);
      font-size: 1rem;
      margin-bottom: 0.5rem;
    }

    .modal-desc {
      font-size: 0.8rem;
      margin-bottom: 1rem;
      max-width: 500px;
    }

    .modal-content label {
      font-weight: 600;
      font-size: 0.8rem;
      margin-top: 0.2rem;
      display: block;
    }

    .modal-content input,
    .modal-content select {
      max-width: 500px;
      width: 100%;
      padding: 0.5rem;
      margin-bottom: 0.5rem;
      margin-top: 7px;
      border: 1px solid #FFCB99;
      border-radius: 30px;
      font-family: 'Poppins';
    }

    .modal-content input:focus {
      outline: none;
      border-color: #FFCB99;
    }

    .modal-content form{
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .grid-input {
      display: flex;
      gap: 1rem;
      margin-top: 0.2rem;
      width: 100%;
    }

    .grid-input > div {
      flex: 1;
    }

    .modal-buttons {
      display: flex;
      justify-content: space-between;
      margin-top: 1.5rem;
    }

    .btn-cancel {
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-weight: 550;
      font-size: 0.80rem;
      border-radius: 30px;
      padding: 0.35rem;
      cursor: pointer;
      width: 48%;
      background-color: #ffffff;
      color: #F68026;
      border: 1.5px solid #F68026;
    }

    .btn-cancel:hover{
      background-color: #F68026;
      border: 1.5px solid #F68026;
      color: #ffffff;
    }

    .btn-save {
      display: flex;
      justify-content: center;
      align-items: center;
      color: white;
      font-weight: 550;
      font-size: 0.80rem;
      border-radius: 30px;
      padding: 0.35rem;
      cursor: pointer;
      width: 48%;
      background-color: #F68026;
      color: #fff;
      border: 1.5px solid #F68026;
    }

    .btn-save:hover{
      background-color: #ffffff;
      border: 1.5px solid #F68026;
      color: #F68026;
    }

    @media (max-width: 1024px) {
      .profile-container {
        flex-direction: column;
        align-items: center;
        margin-top: -240px;
      }

      .profile-card,
      .reminder-card,
      .weekly-progress-card,
      .quote-card,
      .right-cards {
        width: 100% !important;
        max-width: 100% !important;
        margin-left: auto;
        margin-right: auto;
      }

      .right-cards {
        flex-direction: column;
        align-items: center;
        gap: 1.5rem;
        margin-top: 2rem;
      }
    }

    @media (max-width: 768px) {
      nav {
        gap: 1rem;
        flex-wrap: wrap;
      }

      header {
        flex-direction: column;
        align-items: flex-start;
        padding: 1rem;
        height: auto;
      }

      .footer-content {
        flex-direction: column;
        gap: 1rem;
        text-align: center;
      }

      .profile-info-grid {
        flex-direction: column;
      }

      .grid-input {
        flex-direction: column;
        gap: 0.5rem;
      }
    }

    @media (max-width: 480px) {
      .btn-start,
      .btn-result,
      .edit-btn,
      .logout-btn,
      .btn-cancel,
      .btn-save {
        width: 100% !important;
        min-width: unset;
      }
    }
    /* Styling untuk Google Reminder Modal yang sudah diganti namanya */
    .gr-modal {
        display: none; /* Hidden by default */
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0,0,0,0.4);
    }
    .gr-modal-content {
        background-color: #fefefe;
        margin: 15% auto;
        padding: 20px;
        border: 1px solid #888;
        width: 80%;
        max-width: 400px;
        border-radius: 8px;
    }
    .gr-modal-close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
    }
    .gr-modal-close:hover,
    .gr-modal-close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
    .gr-modal-button {
        background-color: #F26E21;
        color: white;
        padding: 10px 20px;
        border: none;
        border-radius: 5px;
        cursor: pointer;
        width: 100%;
        margin-top: 10px;
    }
  </style>
</head>
<body>
@if ($errors->any())
    <div style="padding: 15px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px;">
        <strong>Oops! Terjadi kesalahan validasi:</strong>
        <ul style="margin-left: 20px; margin-top: 10px;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Menampilkan pesan sukses dari session --}}
@if (session('success'))
    <div style="padding: 15px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 5px; margin-bottom: 20px;">
        {{ session('success') }}
    </div>
@endif

{{-- Menampilkan pesan error umum dari session --}}
@if (session('error'))
    <div style="padding: 15px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 5px; margin-bottom: 20px;">
        {{ session('error') }}
    </div>
@endif
  <header>
    <img src="{{ asset('images/Logo.png') }}" class="logo" >
    <nav>
      <a href="/home">Home</a>
      <a href="/latihan">Latihan</a>
      <a href="/progres">Progres</a>
      <a href="/profil" class="nav-icon">
        @php
            $avatar = auth()->user()->gender === 'Perempuan'
                        ? asset('images/ava-cewe.png')
                        : asset('images/ava-cowo.png');
        @endphp
        <img src="{{ $avatar }}" alt="Foto Profil">
      </a>
    </nav>
  </header>

  <section class="hero-section">
    <div class="overlay"></div>
  </section>

  <!-- Container Flex untuk Card -->
  <div class="profile-container">
    <div>
      <!-- Card Kiri -->
      <div class="profile-card">
          @php
            $avatar = auth()->user()->gender === 'Perempuan'
                        ? asset('images/ava-cewe.png')
                        : asset('images/ava-cowo.png');
          @endphp
          <div class="profile-image">
              <img src="{{ $avatar }}" alt="Foto Profil">
          </div>

          <h2 class="profile-name" >{{ Auth::user()->name }}</h2>

          <h4 class="profile-section-title">
            <img src="{{ asset('images/icon-pro1.png') }}" alt="User Icon" class="icon-inline">
            Informasi Data Diri
          </h4>

          <div class="profile-info-grid">
            <div class="profile-column">
              <div class="info-block">
                <div class="label-with-icon">
                  <img src="{{ asset('images/icon-pro2.png') }}" class="icon-info">
                  <span class="label">Umur</span>
                </div>
                <div class="value">{{ Auth::user()->umur }} tahun</div>
              </div>
              <div class="info-block">
                <div class="label-with-icon">
                  <img src="{{ asset('images/icon-pro3.png') }}" class="icon-info">
                  <span class="label">Jenis Kelamin</span>
                </div>
                <div class="value">{{ Auth::user()->gender }}</div>
              </div>
              <div class="info-block">
                <div class="label-with-icon">
                  <img src="{{ asset('images/icon-pro4.png') }}" class="icon-info">
                  <span class="label">Tingkat Aktivitas</span>
                </div>
                <div class="value">{{ Auth::user()->activity }}</div>
              </div>
            </div>
            <div class="profile-column">
              <div class="info-block">
                <div class="label-with-icon">
                  <img src="{{ asset('images/icon-pro5.png') }}" class="icon-info">
                  <span class="label">Berat Badan</span>
                </div>
                <div class="value">{{ Auth::user()->bb }} kg</div>
              </div>
              <div class="info-block">
                <div class="label-with-icon">
                  <img src="{{ asset('images/icon-pro6.png') }}" class="icon-info">
                  <span class="label">Tinggi Badan</span>
                </div>
                <div class="value">{{ Auth::user()->tb }} m</div>
              </div>
              <div class="info-block">
                <div class="label-with-icon">
                  <img src="{{ asset('images/icon-pro7.png') }}" class="icon-info">
                  <span class="label">Tujuan</span>
                </div>
                <div class="value">{{ Auth::user()->goal }}</div>
              </div>
            </div>
          </div>

          <button class="edit-btn">
            <img src="{{ asset('images/icon-pro10.png') }}" alt="Edit-Icon" style="width: 18px; vertical-align: middle; margin-right: 8px;">
            Ubah
          </button>

          <form action="{{ route('logout') }}" method="POST" style="width: 100%;">
            @csrf
            <button type="submit" class="logout-btn">
              <img src="{{ asset('images/icon-pro11.png') }}" alt="Logout Icon" style="width: 16px; vertical-align: middle; margin-right: 8px;">
              Keluar
            </button>
          </form>
      </div>
      <div class="quote-card">
        “Kamu nggak harus sempurna, cukup <br> konsisten — itu sudah luar biasa”
      </div>
    </div>
  

  <!-- Kartu Kanan: Reminder + Progres Mingguan -->
  <div class="right-cards">
    <!-- Card Reminder -->
    <div class="reminder-card">
    <h4 class="profile-section-title" style="border-bottom-color: #F26E21;">
        Reminder Latihan
    </h4>
    <p style="font-size: 0.80rem; color: #333; text-align: justify; margin-top: 0.5rem;">
        Atur pengingat di Google Calendar Anda untuk memulai latihan setiap pukul 07.00 pagi. Mulai harimu dengan gerakan kecil, untuk perubahan besar!
    </p>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
        <div>
            <img src="{{ asset('images/icon-pro8.png') }}" alt="Icon Reminder" class="icon-inline">
            <strong style="font-weight: 700; font-size: 0.8rem;">Atur Jadwal di Google Calendar</strong>
        </div>
        {{-- Tombol untuk membuka modal --}}
        <button id="setupGoogleReminderBtn" style="display: flex; background-color: #F27219; color: white; border: none; padding: 16px 16px; border-radius: 30px; height: 50px; text-align: center; align-items: center; cursor: pointer;">
            Atur Reminder
        </button>
    </div>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 1rem;">
        <div style="display: flex; align-items: center; gap: 0.5rem;">
            <img src="{{ asset('images/icon-pro9.png') }}" class="icon-inline">
            <span style="font-weight: 700; font-size: 0.80rem;">Jam</span>
        </div>
        <div style="font-size: 0.75rem; font-weight: 500;">07:00 WIB</div>
    </div>
</div>

<!-- Modal Form untuk memilih tanggal dengan ID dan Class baru -->
<div id="googleReminderModal" class="gr-modal">
    <div class="gr-modal-content">
        <span class="gr-modal-close">&times;</span>
        <h5 style="margin-top:0;">Atur Periode Reminder</h5>
        <form action="{{ route('google.redirect') }}" method="POST">
            @csrf
            <div style="margin-bottom: 10px;">
                <label for="start_date" style="display:block; margin-bottom: 5px;">Mulai Tanggal:</label>
                <input type="date" id="start_date" name="start_date" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
            </div>
            <div style="margin-bottom: 10px;">
                <label for="end_date" style="display:block; margin-bottom: 5px;">Sampai Tanggal:</label>
                <input type="date" id="end_date" name="end_date" required style="width: 100%; padding: 8px; border-radius: 4px; border: 1px solid #ccc;">
            </div>
            <button type="submit" class="gr-modal-button">Hubungkan ke Google & Buat Event</button>
        </form>
    </div>
</div>

    <!-- Card Progres Latihan Mingguan -->
    <div class="weekly-progress-card">
      <p class="progress-title">Progres Latihan Mingguan</p>
      <hr class="progress-divider">

      <div class="progress-row">
        <img src="{{ asset('images/icon-pro12.png') }}" class="icon-inline">
        <p class="progress-text">Terus bergerak, terus berkembang.</p>
      </div>

      <div class="progress-row">
        <img src="{{ asset('images/icon-pro13.png') }}" class="icon-inline">
        <p class="progress-bold">7/7 Hari Telah Selesai</p>
        <p class="progress-date">19/05 - 25/05</p>
      </div>

      <div class="progress-row">
        <img src="{{ asset('images/icon-pro14.png') }}" alt="Icon Run" class="icon-inline">
        <p class="progress-bold">Siap lanjut ke minggu berikutnya?</p>
      </div>

      <div class="progress-btn-group">
        <button class="btn-start" onclick="window.location.href='{{ url('/latihan?new_week=1') }}'">
            <img src="{{ asset('images/icon-pro16.png') }}" class="icon-inline" />
            Mulai Lagi
        </button>
        <button class="btn-result" onclick="window.location.href='{{ url('/progres?latest_week=1') }}'">
            <img src="{{ asset('images/icon-pro17.png') }}" class="icon-inline" />
            Lihat Hasil
        </button>
      </div>
    </div>
  </div>
</div>

  <footer class="footer">
    <div class="footer-content">
      <img src="{{ asset('images/Logo.png') }}" alt="GerakIn Logo">
      <p>&copy; 2025 GerakIn. All rights reserved</p>
    </div>
  </footer>

  <!-- Pop up ubah data -->
  <div id="editModal" class="modal" style="display: none;">
    <div class="modal-content">
      <span class="close" onclick="closeModal()">&times;</span>
      <h3 class="modal-title"><img src="{{ asset('images/icon-pro10.png') }}" class="icon-inline"> Ubah Informasi Data Diri</h3>
      <p class="modal-desc">Perbarui data dirimu agar program latihan dan perhitungan kebugaran jadi lebih akurat. 
        Yuk, isi dengan jujur dan sesuai kondisimu sekarang!</p>

      <form method="POST" action="{{ route('profil.update') }}">
        @csrf
        @method('PUT')

        <label>Nama Lengkap</label>
        <input type="text" name="name" value="{{ Auth::user()->name }}" required>

        <div class="grid-input">
          <div>
            <label>Umur</label>
            <input type="text" name="umur" value="{{ Auth::user()->umur }}" required>
          </div>
          
          <div>
            <label>Jenis Kelamin</label>
            <select name="gender" required>
              <option value="Perempuan" {{ Auth::user()->gender == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
              <option value="Laki-laki" {{ Auth::user()->gender == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            </select>
          </div>
        </div>
        
        <label>Tingkat Aktivitas</label>
        <select name="activity" required>
          <option value="Pemula" {{ Auth::user()->activity == 'Pemula' ? 'selected' : '' }}>Pemula</option>
          <option value="Aktif" {{ Auth::user()->activity == 'Aktif' ? 'selected' : '' }}>Aktif</option>
        </select>

        <div class="grid-input">
          <div>
            <label>Berat Badan (kg)</label>
            <input type="number" step="0.1" name="bb" value="{{ Auth::user()->bb }}" required>
          </div>
          <div>
            <label>Tinggi Badan (m)</label>
            <input type="number" step="0.01" name="tb" value="{{ Auth::user()->tb }}" required>
          </div>
        </div>

        <label>Tujuan</label>
        <input type="text" name="goal" value="{{ Auth::user()->goal }}" required>

        <label>Email</label>
        <input type="email" name="email" value="{{ Auth::user()->email }}" required>

        <label>Password</label>
        <div style="position: relative;">
          <input type="password" name="password" id="passwordInput" placeholder="******" required style="padding-right: 40px;">

          <!-- Eye Open -->
          <span id="togglePassword" onclick="togglePassword()" 
                style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;">
            
            <!-- Eye Open -->
            <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20">
              <path d="M12 4.5C7 4.5 2.7 8.3 1 12c1.7 3.7 6 7.5 11 7.5s9.3-3.8 11-7.5c-1.7-3.7-6-7.5-11-7.5zm0 13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-9a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z"/>
            </svg>

            <!-- Eye Closed (disembunyikan awalnya) -->
            <svg id="eyeClosed" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="20" height="20" style="display: none;">
              <path d="M12 4.5C7 4.5 2.7 8.3 1 12c.5 1 1.1 2 1.9 2.9l-1.3 1.3 1.4 1.4 1.3-1.3c1.8 1.6 4 2.7 6.7 2.7 5 0 9.3-3.8 11-7.5-.6-1.3-1.5-2.5-2.5-3.6l1.3-1.3-1.4-1.4-1.3 1.3c-1.8-1.6-4-2.7-6.7-2.7-1.5 0-2.9.4-4.2 1l1.4 1.4A5.4 5.4 0 0 1 12 7c3 0 5.5 2.5 5.5 5.5 0 1-.3 1.9-.8 2.7l1.4 1.4c.8-.9 1.4-1.9 1.9-2.9C21.3 8.3 17 4.5 12 4.5z"/>
            </svg>

          </span>
        </div>

        <div class="modal-buttons">
          <button type="button" class="btn-cancel" onclick="closeModal()">Batal</button>
          <button type="submit" class="btn-save">Simpan</button>
        </div>
      </form>
    </div>
  </div>
  
  <script>
    // --- PENGELOLAAN MODAL UNTUK EDIT PROFIL ---
    const editModal = document.getElementById("editModal");
    const editBtn = document.querySelector(".edit-btn");

    // Fungsi untuk membuka modal edit
    function openEditModal() {
        if (editModal) {
            editModal.style.display = 'flex';
            document.body.classList.add('modal-open');
        }
    }

    // Fungsi untuk menutup modal edit
    function closeEditModal() {
        if (editModal) {
            editModal.style.display = 'none';
            document.body.classList.remove('modal-open');
        }
    }

    // Pasang event listener ke tombol edit
    if (editBtn) {
        editBtn.addEventListener("click", openEditModal);
    }
    
    // Pasang event listener ke tombol close di dalam modal edit
    const editModalCloseBtn = editModal.querySelector(".close");
    if(editModalCloseBtn) {
        editModalCloseBtn.addEventListener("click", closeEditModal);
    }


    // --- PENGELOLAAN MODAL UNTUK GOOGLE REMINDER ---
    const googleReminderModal = document.getElementById("googleReminderModal");
    const setupGoogleReminderBtn = document.getElementById("setupGoogleReminderBtn");
    
    // Pasang event listener ke tombol atur reminder
    if (setupGoogleReminderBtn) {
        setupGoogleReminderBtn.onclick = function() {
            if (googleReminderModal) {
                googleReminderModal.style.display = "block";
            }
        }
    }

    // Pasang event listener ke tombol close di dalam modal reminder
    const googleReminderCloseBtn = googleReminderModal.querySelector(".gr-modal-close");
    if (googleReminderCloseBtn) {
        googleReminderCloseBtn.onclick = function() {
            if (googleReminderModal) {
                googleReminderModal.style.display = "none";
            }
        }
    }


    // --- EVENT LISTENER GLOBAL UNTUK MENUTUP MODAL SAAT KLIK DI LUAR ---
    window.onclick = function(event) {
        // Cek apakah klik di luar modal edit
        if (event.target == editModal) {
            closeEditModal();
        }
        // Cek apakah klik di luar modal reminder
        if (event.target == googleReminderModal) {
            googleReminderModal.style.display = "none";
        }
    }


    // --- FUNGSI UNTUK TOGGLE PASSWORD ---
    function togglePassword() {
        const passwordInput = document.getElementById("passwordInput");
        const eyeOpen = document.getElementById("eyeOpen");
        const eyeClosed = document.getElementById("eyeClosed");

        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            eyeOpen.style.display = "none";
            eyeClosed.style.display = "inline";
        } else {
            passwordInput.type = "password";
            eyeOpen.style.display = "inline";
            eyeClosed.style.display = "none";
        }
    }
</script>
</body>
</html>
