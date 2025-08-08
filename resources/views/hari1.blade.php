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
        <h2><img src="{{ asset('images/latihan/card1.png') }}" alt="Calendar Icon" class="icon-img">Hari Ke-1</h2>
        <strong><img src="{{ asset('images/latihan/icon-step.png') }}" alt="Shoe Icon" class="icon-img">
            Selamat datang di hari pertama!
        </strong>
        <p class="intro-text">
            Hari ini kamu akan memulai program dengan latihan kardio ringan dan gerakan mobilitas yang 
            membantu tubuh beradaptasi. Latihan ini dirancang untuk meningkatkan sirkulasi darah dan membuka sendi, 
            sebagai fondasi yang bagus untuk hari-hari berikutnya. Yuk, mulai gerakan pertamamu dan jangan lupa atur napas!
        </p>

        <!-- Card Info -->
        <div class="info-card">
            <div class="info-text">
                <p><img src="{{ asset('images/latihan/card2.png') }}" alt="Running Icon" class="icon-img">
                    <strong>Full Body Cardio + Mobilitas</strong>
                </p>
                <p><img src="{{ asset('images/latihan/icon-putaran.png') }}" alt="Rotate Icon" class="icon-img">
                    <strong>3 Putaran Latihan Inti</strong>
                </p>
                <p><img src="{{ asset('images/latihan/icon-istirahat.png') }}" alt="Stopwatch Icon" class="icon-img">
                    <strong>30 Detik Istirahat Tiap Putaran</strong>
                </p>
                <p><img src="{{ asset('images/icon-pro7.png') }}" alt="Target Icon" class="icon-img">
                    <strong>Tujuan</strong> 
                </p>
                <span>Meningkatkan detak jantung, membakar kalori, dan mobilisasi sendi.</span>

            </div>
            <div class="info-image">
                <img src="{{ asset('images/latihan/hari1.png') }}" alt="Latihan Hari 1">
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
            <span id="putaran-status" class="putaran">Putaran 1 dari 3</span>
        </div>
            <p class="latihan-subtitle">
                <strong>Ikuti Latihan ini Sesuai Urutannya untuk Hasil Maksimal!</strong><br>
                <span>Setiap gerakan dirancang dengan urutan tertentu agar tubuhmu siap, kuat, dan tetap aman. 
                    Yuk, jalankan satu per satu — mulai dari yang pertama sampai selesai.</span>
            </p>

            <!-- CARD LATIHAN 1 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/uLVt6u15L98?si=TOmcyVHIiVMr_Ryv">
                    <img src="{{ asset('images/hari1/hari1.1.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Jumping Jack</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Berdiri tegak dengan kaki rapat dan tangan di sisi tubuh.
                        <br>2. Lompat sambil merentangkan kaki ke samping dan tangan ke atas hingga menyatu.
                        <br>3. Kembali ke posisi awal, lalu ulangi gerakan dengan ritme stabil.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 2 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/x4ISQVdWOjA?si=s7Irzo0ASTUshiec">
                    <img src="{{ asset('images/hari1/hari1.2.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>High Knees</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Berdiri tegak, lalu angkat lutut kanan setinggi pinggang.
                        <br>2. Segera ganti dengan lutut kiri secepat mungkin, seperti berlari di tempat.
                        <br>3. Gunakan tangan untuk membantu ritme.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 3 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/shorts/n6rM7N-PPGA?si=OIyNejWyL_tdE8S4">
                    <img src="{{ asset('images/hari1/hari1.3.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Shoulder Roll + Arm Circle</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 30 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Berdiri tegak, rilekskan bahu.
                        <br>2. Gulung bahu ke depan dalam gerakan melingkar selama 15 detik, lalu ke belakang selama 15 detik.
                        <br>3. Setelah itu, rentangkan tangan ke samping dan lakukan putaran kecil (arm circle) searah jarum jam, lalu berlawanan arah.
                    </p>
                    <button class="btn-mulai" data-duration="30">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 4 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/xqvCmoLULNY?si=2Cm0qIw8MBu3CTP7">
                    <img src="{{ asset('images/hari1/hari1.4.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Squat</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Berdiri dengan kaki selebar bahu.
                        <br>2. Turunkan pinggul seperti duduk di kursi, jaga punggung tetap lurus.
                        <br>3. Dorong kembali ke atas melalui tumit.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD LATIHAN 5 -->
            <div class="latihan-card">
                <div class="latihan-video" data-video="https://www.youtube.com/embed/TNiCnfDJzEc?si=hwFDKnvVFegVwOuH">
                    <img src="{{ asset('images/hari1/hari1.5.png') }}">
                </div>

                <div class="latihan-info">
                    <div class="latihan-title">
                        <h3>Plank Walkout</h3>
                        <span class="duration">
                            <img src="{{ asset('images/latihan/icon-timer.png') }}" alt="Durasi" class="icon-inline"> 45 Detik
                        </span>
                    </div>
                    <p>Langkah-langkah:
                        <br>1. Berdiri, lalu tekuk tubuh dan sentuh lantai dengan tangan.
                        <br>2. Jalan tangan ke depan hingga posisi plank.
                        <br>3. Tahan sebentar, lalu jalan tangan kembali ke posisi berdiri.
                        <br>4. Ulangi gerakan dengan kontrol.
                    </p>
                    <button class="btn-mulai" data-duration="45">Mulai</button>
                </div>
            </div>

            <!-- CARD PENUTUP -->
            <!-- CARD PENUTUP -->
        <div class="latihan-finish">
            <p>
                <strong>Selesaikan semua gerakan di atas sebanyak</strong> <b class="highlight">3 kali putaran</b><strong>.</strong><br>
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
                    <div class="session-video" data-video="https://www.youtube.com/embed/MunJHoBEXzI?si=cPil1BGFaSTkgVzJ">
                        <div class="thumbnail-wrapper">
                            <img src="{{ asset('images/hari1/pendinginan.png') }}">
                        </div>
                    </div>
                </div>
                <div class="session-right">
                    <h3>Latihan selesai, tapi jangan langsung berhenti!</h3>
                    <span>Tubuhmu butuh waktu untuk kembali ke kondisi normal. Pendinginan membantu menurunkan detak jantung secara bertahap, 
                        mengurangi ketegangan otot, dan mempercepat pemulihan. Luangkan waktu sekitar 3 menit untuk melakukan gerakan seperti 
                        yang ada pada video.</span>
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

    // ✅ Tambah checkbox Putaran 1 (tidak tercentang)
    const putaran1Checkbox = document.createElement("label");
    putaran1Checkbox.classList.add("checkbox-label");
    putaran1Checkbox.innerHTML = `
        <input type="checkbox" id="chk-putaran1">
        <span>Putaran 1</span>
    `;
    finishContainer.insertBefore(putaran1Checkbox, buttons[0]);

    // Disable tombol Putaran 3 di awal
    buttons[1].disabled = true;

    // Fungsi cek denyut
    function cekPutaran() {
        if (currentPutaran === 3) {
            inputDenyut.disabled = false;
            btnSimpan.disabled = false;
        } else {
            inputDenyut.disabled = true;
            btnSimpan.disabled = true;
        }
    }

    // Event klik tombol putaran
    buttons.forEach((btn, index) => {
        btn.addEventListener("click", function () {
            currentPutaran = index + 2; // Putaran 2 atau 3
            putaranStatus.textContent = `Putaran ${currentPutaran} dari 3`;

            // Ubah tombol menjadi checkbox kosong
            const checkboxLabel = document.createElement("label");
            checkboxLabel.classList.add("checkbox-label");
            checkboxLabel.innerHTML = `
                <input type="checkbox" id="chk-putaran${currentPutaran}">
                <span>Putaran ${currentPutaran}</span>
            `;
            finishContainer.insertBefore(checkboxLabel, btn);
            btn.remove();

            // Scroll otomatis ke awal latihan inti
            latihanSection.scrollIntoView({ behavior: "smooth" });

            // Jika Putaran 2, aktifkan Putaran 3 hanya setelah user centang checkbox Putaran 2
            if (currentPutaran === 2) {
                const chk2 = document.getElementById("chk-putaran2");
                chk2.addEventListener("change", () => {
                    if (chk2.checked) {
                        buttons[1].disabled = false;
                        buttons[1].classList.add("active");
                    } else {
                        buttons[1].disabled = true;
                        buttons[1].classList.remove("active");
                    }
                });
            }

            cekPutaran();
        });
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
