<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hari 1 - Latihan Pemula</title>
    <link rel="stylesheet" href="{{ asset('css/hari1.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>
</head>
<body>

    <header>
    <img src="{{ asset('images/Logo.png') }}" class="logo" >
    <nav>
      <a href="/home">Home</a>
      <a href="/latihan" class="active">Latihan</a>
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

  <!-- Tombol Kembali -->
  <div class="back-btn">
        <a href="{{ url('/latihan') }}"><i class="fas fa-arrow-left"></i></a>
        </div>

    <!-- Hero Section -->
    <section class="hero-container">
        <h2><img src="{{ asset('images/latihan/card1.png') }}" alt="Calendar Icon" class="icon-img">Hari Ke-4</h2>
        <strong><img src="{{ asset('images/latihan/icon-step.png') }}" alt="Shoe Icon" class="icon-img">
            Selamat datang di hari keempat!
        </strong>
        <p class="intro-text">
        Setelah menjalani latihan yang cukup intens, saatnya tubuhmu mendapatkan waktu untuk memulihkan diri. Hari 
        ini kamu akan melakukan serangkaian gerakan peregangan dan pernapasan ringan untuk membantu meredakan ketegangan,
        membuka sendi, dan menyegarkan pikiran. Yuk, mulai gerakan pertamamu dan jangan lupa atur napas!
        </p>

        <!-- Card Info -->
        <div class="info-card">
            <div class="info-text">
                <p><img src="{{ asset('images/latihan/card2.png') }}" alt="Running Icon" class="icon-img">
                    <strong>Aktif Recovery (Yoga Ringan)</strong>
                </p>
                <p><img src="{{ asset('images/latihan/icon-putaran.png') }}" alt="Rotate Icon" class="icon-img">
                    <strong>1 Putaran Latihan Inti</strong>
                </p>
                <p><img src="{{ asset('images/icon-pro7.png') }}" alt="Target Icon" class="icon-img">
                    <strong>Tujuan</strong> 
                </p>
                <span>Meningkatkan fleksibilitas dan mengurangi ketegangan..</span>

            </div>
            <div class="info-image">
                <img src="{{ asset('images/latihan/hari4.png') }}" alt="Latihan Hari 1">
            </div>
        </div>

        <!-- PEMANASAN -->
        <div class="session-card">
            <div class="session-text">
                <h2>1. Sesi Pemanasan</h2>
            </div>
            <div class="session-content">
                <div class="session-left">
                    <!-- Session Image / Video -->
                    <div class="session-video" data-video="https://www.youtube.com/embed/ZZ2YdZ6IYxg">
                        <div class="thumbnail-wrapper">
                            <img src="{{ asset('images/hari1/pemanasan1.png') }}">
                        </div>
                    </div>
                </div>
                <div class="session-right">
                    <h3>Siapkan Tubuhmu Sebelum Latihan</h3>
                    <span>Sebelum memulai latihan inti, penting banget untuk memanaskan tubuhmu terlebih dahulu. 
                        Pemanasan ini berdurasi 3 menit dan akan membantu meningkatkan suhu otot, memperlancar 
                        aliran darah, serta mengurangi risiko cedera saat latihan. Ikuti video pemanasan di samping 
                        dengan gerakan sederhana dan dinamis agar tubuhmu lebih siap, fokus, dan stabil untuk sesi latihan utama hari ini.</span>
                </div>
            </div>
        </div>

    <!----LATIHAN INTI---->
        <div class="latihan-section">
             <div class="latihan-header">
            <h2>2. Latihan Inti</h2>
            <span id="putaran-status" class="putaran">1 Putaran</span>
        </div>
            <p class="latihan-subtitle">
                <strong>Ikuti Latihan ini Sesuai Urutannya untuk Hasil Maksimal!</strong><br>
                <span>Setiap gerakan dirancang dengan urutan tertentu agar tubuhmu siap, kuat, dan tetap aman. 
                    Yuk, jalankan satu per satu — mulai dari yang pertama sampai selesai.</span>
            </p>

            <!-- CARD LATIHAN 1 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/xqGjw6L3TCw?si=s9u_WLDgJ9ZKg468">
                    <img src="{{ asset('images/hari4/hari4.1.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Cat-Cow Stretch</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Mulai di posisi merangkak, tangan sejajar bahu, lutut sejajar pinggul.
                        <br>2. Lengkungkan punggung ke atas, tarik dagu ke dada, tekan tangan ke lantai (Cat Pose).
                        <br>3. Lalu turunkan perut, angkat dada dan pandangan ke atas, buka bahu (Cow Pose).
                        <br>4. Ulangi perlahan sesuai ritme napas selama 45 detik.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 2 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/nMp3MlTz9fA?si=VHs7LEKLgi8Raitl">
                    <img src="{{ asset('images/hari4/hari4.2.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Child’s Pose</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Mulai duduk di tumit, lutut selebar pinggul.
                        <br>2. Rangkahkan tangan ke depan, turunkan dada dan dahi ke matras.
                        <br>3. Tahan posisi selama ±12 detik sambil bernapas dalam.
                        <br>4. Perlahan kembali ke posisi duduk tegak untuk rileks sejenak.
                        <br>5. Ulangi gerakan ini sebanyak 3 kali dalam total waktu 45 detik.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 3 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/z21McHHOpAg?si=6RQc5a6FxYQ4fBA3">
                    <img src="{{ asset('images/hari4/hari4.3.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Cobra Stretch</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 30 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Mulai tengkurap di matras, tangan di bawah bahu, siku dekat tubuh.
                        <br>2. Tarik napas, angkat dada perlahan ke atas hingga lengan hampir lurus (Cobra).
                        <br>3. Tahan sejenak ±12detik, lalu turunkan tubuh kembali perlahan ke posisi awal.
                        <br>4. Ulangi gerakan ini sebanyak 3 kali dalam 45 detik, sambil tetap bernapas perlahan dan rileks.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 4 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/EC7RGJ975iM?si=muEGvXiHclKBi9sg">
                    <img src="{{ asset('images/hari4/hari4.4.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Downward Dog</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Mulai dari posisi merangkak, lalu angkat pinggul ke atas hingga tubuh membentuk huruf “V” terbalik.
                        <br>2. Luruskan tangan ke depan dan tekan telapak tangan ke matras.
                        <br>3. Usahakan tumit mendekati lantai dan punggung memanjang.
                        <br>4. Tahan posisi ini selama 45 detik sambil bernapas perlahan dan stabil.
                        <br><img src="{{ asset('images/icon-warning.png') }}" class="icon-inline">
                        Jika tumit belum bisa menyentuh lantai, tidak masalah — fokus pada panjang tulang belakang dan kenyamanan posisi.                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 5 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/18C2lFTj5j0?si=SMrr5rIvywtwSCS_">
                    <img src="{{ asset('images/hari4/hari4.5.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Deep Squat Hold</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Berdiri dengan kaki lebih lebar dari pinggul, jari kaki sedikit mengarah ke luar.
                        <br>2. Turunkan tubuh ke posisi jongkok dalam (deep squat).
                        <br>3. Letakkan siku di bagian dalam lutut, lalu dorong lutut ke luar perlahan.
                        <br>4. Jaga punggung tetap tegak dan tahan posisi ini selama 45 detik sambil bernapas dalam.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD PENUTUP -->
            <!-- CARD PENUTUP -->
        <div class="latihan-finish">
            <p>
                <strong>Selesaikan semua gerakan di atas sebanyak</strong> <b class="highlight">1 kali putaran</b><strong>.</strong><br>
                Istirahatlah kurang lebih <span class="highlight">30 detik</span> di antara tiap putaran.<br>
                <span class="highlight">Tandai</span> setiap putaran selesai — karena progres itu layak dirayakan!
            </p>

            <div class="finish-container">
                <div class="finish-buttons">
                    <button class="btn-finish active">Mulai Putaran 2</button>
                    <button class="btn-finish" disabled>Mulai Putaran 3</button>
                </div>
            </div>
        </div>
        </div>

        <div class="card-denyut">
        <div class="denyut-left">
            <h3>Catat Denyut Jantungmu Sekarang!</h3>
            <p>
                Setelah menyelesaikan latihan inti hari ini, saatnya kamu mengukur denyut jantung untuk melihat
                seberapa keras tubuhmu bekerja.
            </p>
            <strong>Langkah-Langkah:</strong>
            <ol>
                <li>Duduk tenang selama 30 detik setelah latihan.</li>
                <li>Temukan denyut di pergelangan tangan atau leher.</li>
                <li>Hitung jumlah denyutan selama 15 detik.</li>
                <li>Kemudian masukkan hasil denyut jantungmu di bawah ini!</li>
            </ol>

            <div class="denyut-input">
                <input id="input-denyut" type="text" placeholder="Hasil Denyut Jantung" disabled>
                <span class="bpm-label">BPM</span>
               <button id="btn-simpan" class="btn-simpan" disabled>Simpan</button>
            </div>
        </div>
        <div class="denyut-right">
            <img src="{{ asset('images/latihan catat-denyut.png') }}">
        </div>
    </div>

        <!-- PENDINGINAN -->
        <div class="session-card">
            <div class="session-text">
                <h2>3. Sesi Pendinginan</h2>
            </div>
            <div class="session-content">
                <div class="session-left">
                    <!-- Session Image / Video -->
                    <div class="session-video" data-video="https://www.youtube.com/embed/NJim3oaJXc4?si=z3vTMCRDC6e6j550">
                        <div class="thumbnail-wrapper">
                            <img src="{{ asset('images/hari4/pendinginan4.png') }}">
                        </div>
                    </div>
                </div>
                <div class="session-right">
                    <h3>Latihan selesai, sekarang ayo lakukan Napas Diafragma!</h3>
                    <span>Setelah seluruh gerakan selesai, saatnya membantu tubuhmu benar-benar tenang lewat napas perlahan. 
                        Napas diafragma membantu menurunkan stres, menyeimbangkan sistem saraf, dan mengembalikan fokus. 
                        Lakukan perlahan selama ±45 detik, cukup duduk atau berbaring santai.</span><br>
                        <span>Langkah-langkah:
                        <br>1. Duduk dengan posisi nyaman, lalu letakkan satu tangan di dada, satu di perut.
                        <br>2. Tarik napas dari hidung, rasakan perut terangkat (tangan di dada tetap diam).
                        <br>3. Hembuskan pelan dari mulut, rasakan perut turun.
                        <br>4. Ulangi dengan tenang selama 10x pengulangan atau ±45 detik.</span>
                </div>                
            </div>
        </div>
    
        <!-- ✅ Popup Video -->
        <div id="video-modal" class="video-modal">
            <div class="video-content">
                <span class="close-btn">&times;</span>
                <iframe id="video-frame" src="" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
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
 const HARI_KE = {{ $hari_ke }};
    document.getElementById("btn-simpan").addEventListener("click", function () {
    const bpm = document.getElementById("input-denyut").value;

    if (bpm === "") {
        alert("Harap masukkan hasil denyut jantung terlebih dahulu!");
        return;
    }

    fetch("{{ route('latihan.simpan-bpm') }}", {
    method: "POST",
    headers: {
        "Content-Type": "application/json",
        "Accept": "application/json",
        "X-CSRF-TOKEN": "{{ csrf_token() }}"
    },
    body: JSON.stringify({
    hari_ke: HARI_KE,
    bpm: bpm
})
})

    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert("✅ BPM berhasil disimpan!");
        }
    })
    .catch(err => console.error(err));
    });
    
    document.addEventListener("DOMContentLoaded", () => {
    let currentPutaran = 1;
    const putaranStatus = document.getElementById("putaran-status");
    const buttons = document.querySelectorAll(".btn-finish");
    const finishContainer = document.querySelector(".finish-buttons");
    const inputDenyut = document.getElementById("input-denyut");
    const btnSimpan = document.getElementById("btn-simpan");
    const latihanSection = document.querySelector(".latihan-section");

    // ✅ Hapus tombol putaran 2 dan 3 jika ada
    buttons.forEach(btn => btn.remove());

    // ✅ Tambah checkbox Putaran 1
    const putaran1Checkbox = document.createElement("label");
    putaran1Checkbox.classList.add("checkbox-label");
    putaran1Checkbox.innerHTML = `
        <input type="checkbox" id="chk-putaran1">
        <span>Putaran 1</span>
    `;
    finishContainer.appendChild(putaran1Checkbox);

    // Fungsi cek denyut
    function cekPutaran() {
        if (currentPutaran === 1) {
            inputDenyut.disabled = false;
            btnSimpan.disabled = false;
        } else {
            inputDenyut.disabled = true;
            btnSimpan.disabled = true;
        }
    }

    // ✅ Aktifkan input denyut setelah checkbox dicentang
    document.getElementById("chk-putaran1").addEventListener("change", function () {
        if (this.checked) {
            inputDenyut.disabled = false;
            btnSimpan.disabled = false;
        } else {
            inputDenyut.disabled = true;
            btnSimpan.disabled = true;
        }
    });


    // Popup video
    const videos = document.querySelectorAll(".session-video, .latihan-video");
    const modal = document.getElementById("video-modal");
    const iframe = document.getElementById("video-frame");
    const closeBtn = document.querySelector(".close-btn");

    videos.forEach(video => {
        video.addEventListener("click", () => {
            const videoURL = video.getAttribute("data-video") + "?autoplay=1";
            iframe.src = videoURL;
            modal.style.display = "block";
        });
    });

    closeBtn.addEventListener("click", () => {
        modal.style.display = "none";
        iframe.src = "";
    });

    window.addEventListener("click", (e) => {
        if (e.target === modal) {
            modal.style.display = "none";
            iframe.src = "";
        }
    });

    // Countdown button
    document.querySelectorAll('.btn-mulai').forEach(button => {
        button.addEventListener('click', function () {
            let duration = parseInt(this.getAttribute('data-duration'));
            let countdown = duration;
            this.classList.add('btn-countdown');
            this.disabled = true;

            let timer = setInterval(() => {
                this.textContent = `00:${countdown < 10 ? '0' : ''}${countdown}`;
                countdown--;

                if (countdown < 0) {
                    clearInterval(timer);
                    this.textContent = "Selesai";
                    this.style.background = "#47B885";
                }
            }, 1000);
        });
    });

    cekPutaran();
});
</script>



</body>
</html>
