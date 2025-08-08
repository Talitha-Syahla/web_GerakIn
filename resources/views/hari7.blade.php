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
        <h2><img src="{{ asset('images/latihan/card1.png') }}" alt="Calendar Icon" class="icon-img">Hari Ke-7</h2>
        <strong><img src="{{ asset('images/latihan/icon-step.png') }}" alt="Shoe Icon" class="icon-img">
            Selamat datang di hari ketujuh!
        </strong>
        <p class="intro-text">
        Memberi tubuh waktu untuk pulih secara menyeluruh setelah 6 hari bergerak. Hari ini kamu tidak berlatih keras — 
        cukup hadir dan bernapas.
        </p>

        <!-- Card Info -->
        <div class="info-card">
            <div class="info-text">
                <p><img src="{{ asset('images/latihan/card2.png') }}" alt="Running Icon" class="icon-img">
                    <strong>Istirahat Aktif</strong>
                </p>
                <p><img src="{{ asset('images/latihan/icon-putaran.png') }}" alt="Rotate Icon" class="icon-img">
                    <strong>1 Putaran </strong>
                </p>
                <p><img src="{{ asset('images/icon-pro7.png') }}" alt="Target Icon" class="icon-img">
                    <strong>Tujuan</strong> 
                </p>
                <span>Memberi tubuh waktu untuk pulih dan menenangkan otot setelah 6 hari latihan berturut-turut.</span>

            </div>
            <div class="info-image">
                <img src="{{ asset('images/latihan/hari7.png') }}" alt="Latihan Hari 1">
            </div>
        </div>

        

    <!----LATIHAN INTI---->
        <div class="latihan-section">
             <div class="latihan-header">
            <h2>Latihan Hari Ini</h2>
        </div>
            <p class="latihan-subtitle">
                <strong>Ikuti Latihan ini Sesuai Urutannya untuk Hasil Maksimal!</strong><br>
                <span>Yuk, jalankan satu per satu — mulai dari yang pertama sampai selesai.</span>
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
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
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
                <div class="latihan-video" data-video="https://www.youtube.com/embed/NJim3oaJXc4?si=z3vTMCRDC6e6j550">
                    <img src="{{ asset('images/hari4/pendinginan4.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Napas Diafragma</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 2 Menit
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Duduk dengan posisi nyaman, lalu letakkan satu tangan di dada, satu di perut.
                        <br>2. Tarik napas dari hidung, rasakan perut terangkat (tangan di dada tetap diam).
                        <br>3. Hembuskan pelan dari mulut, rasakan perut turun.
                        <br>4. Ulangi dengan tenang selama 2 menit.
                    </p>
                    <button class="btn-mulai" data-duration="120">Mulai</button>
                </div>
            </div>

            <!-- CARD PENUTUP -->
        <div class="latihan-finish">
            <p>
                <strong>Selesaikan semua gerakan di atas sebanyak</strong> <b class="highlight">1 kali putaran</b><strong>.</strong><br>
                Fokus pada napas dan rileksasi selama setiap gerakan. <br>Setelah selesai, <span class="highlight">tandai</span>  latihanmu hari ini — karena recovery juga 
                bagian dari progres!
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
            let minutes = Math.floor(countdown / 60);
            let seconds = countdown % 60;
            this.textContent = `${minutes < 10 ? '0' : ''}${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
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
