<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Latihan - GerakIn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins';
        }

        body {
            background: #ffffff;
            min-height: 100vh;
            margin: 0 auto;
            color: #333;
            line-height: 1.6;
            padding-top: 65px;
            width: 100%;
            display: flex;
            flex-direction: column;
        }

        body>*:last-child {
            margin-bottom: 0 !important;
        }

        main {
            flex: 1;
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
            z-index: 1000;
            /* pastikan muncul di atas konten lain */
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
            box-shadow: 0 6px 20px rgba(242, 114, 25, 0.1);
            /* Lebih natural */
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

        .latihan-hero {
            width: 1100px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            display: flex;
            gap: 3rem;
            margin-top: 40px;
            align-items: center;
            margin-inline: auto;
            padding: 0 2rem;
            flex-wrap: wrap;
        }

        .latihan-hero img {
            max-width: 350px;
            border-radius: 10px;
        }

        .latihan-hero .text {
            flex: 1;
            min-width: 280px;
        }

        .latihan-hero h2 {
            font-size: 1.3rem;
            font-weight: 800;
            margin-bottom: 0.75rem;
        }

        .latihan-hero p {
            font-size: 0.95rem;
            color: #333;
            text-align: justify;
            margin-bottom: 0.5rem;
        }

        .latihan-hero .progress-text {
            font-weight: 700;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }

        .progress-container {
            margin-top: 5px;
            width: 100%;
            max-width: 700px;
        }

        .progress-label {
            padding-bottom: 5px;
            margin-bottom: 7px;
            line-height: 1.4;
        }

        .progress-text {
            color: #2A9F6E;
            font-weight: 600;
        }

        .progress-bar-wrapper {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: fit-content; /* ✅ Lebar pas sesuai jumlah step */
            margin: 0 auto;
        }
        
        .progress-step {
            display: flex;
            align-items: center;
        }

        .circle {
            width: 14px;
            height: 14px;
            background-color: #E7E7E7;
            border-radius: 50%;
            z-index: 1;
        }

        .circle.completed {
            background-color: #2A9F6E;
        }

        .line {
            width: 50px; /* ✅ Atur jarak antar step */
            height: 4px;
            background-color: #E7E7E7;
            flex-shrink: 0;
        }

        .line.active {
            background-color: #2A9F6E;
        }

        .progress-bar-track {
            position: relative;
            min-width: 280px;
            background-color: #E7E7E7;
            border-radius: 10px;
            height: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 6px;
            width: 100%;
            min-width: unset;
        }

        .progress-point {
            width: 8px;
            height: 8px;
            background-color: #2A9F6E;
            border-radius: 50%;
            position: relative;
            z-index: 1;
        }

        .progress-point.active {
            background-color: #2A9F6E;
            width: 32px;
            height: 20px;
            border-radius: 999px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-left: -10px;
        }

        .progress-point.active .inner-dot {
            width: 6px;
            height: 6px;
            background-color: white;
            border-radius: 50%;
        }

        .program-section {
            width: 1100px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            margin: 2rem auto;
            padding: 0 2rem;
        }

        .program-section h3 {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .program-section p {
            font-size: 0.95rem;
            color: #333;
            text-align: justify;
            margin-bottom: 1.5rem;
        }

        .carousel-container {
            display: flex;
            width: 1100px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            margin-bottom: 2rem;
            overflow-x: auto;
            scroll-behavior: smooth;
            gap: 3rem;
        }

        .carousel-container::-webkit-scrollbar {
            display: none;
        }

        .latihan-card {
            flex: 0 0 285px;
            margin-bottom: 2rem;
            background-color: #FFF2E6;
            box-shadow: 0 6px 20px rgba(242, 114, 25, 0.3);
            border: 1.5px solid #F68026;
            border-radius: 10px;
            padding: 1.2rem;
            display: flex;
            flex-direction: column;
            gap: 0rem;
            min-height: 200px;
        }

        .latihan-card img {
            width: 100%;
            height: 130px;
            object-fit: cover;
            margin-bottom: 5px;
            border-radius: 6px;
        }

        .latihan-card .lat {
            margin-bottom: 15px;
        }

        .latihan-card h4 {
            font-size: 0.85rem;
            font-weight: 700;
            min-width: 250px;
            color: #000;
        }

        .latihan-card p {
            font-size: 0.75rem;
            color: #000;
            min-height: 50px;
            line-height: 1.4;
            padding-left: 1.9rem;
            padding-right: 0.95rem;
        }

        .latihan-card:hover {
            transform: translateY(-5px);
            transition: transform 0.5s ease;
        }

        .latihan-card button {
            padding: 0;
            background: #F68026;
            border: 1.5px solid #F68026;
            border-radius: 30px;
            color: #fff;
            font-weight: bold;
            cursor: pointer;
            width: 120px;
            height: 35px;
            align-items: center;
            margin-left: auto;
            margin-right: auto;
        }

        .latihan-card button:hover {
            background-color: white;
            color: #F68026;
            border: 1.5px solid #F68026;
        }

        .latihan-card .btn2 {
            padding: 0;
            background: #ffffff;
            border: 1.5px solid #F68026;
            border-radius: 30px;
            color: #F68026;
            font-weight: bold;
            cursor: pointer;
            width: 120px;
            height: 35px;
            align-items: center;
            margin-left: auto;
            margin-right: auto;
        }

        .latihan-card .btn2:hover {
            background-color: #F68026;
            color: white;
            border: 1.5px solid #F68026;
        }

        .carousel-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            margin-top: 2rem;
        }

        .latihan-carousel {
            display: flex;
            gap: 3rem;
            overflow-x: auto;
            scroll-behavior: smooth;
            scroll-snap-type: x mandatory;
            padding: 1rem 3rem;
        }

        .latihan-carousel::-webkit-scrollbar {
            display: none;
        }

        .arrow-btn {
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 10;
        }

        .arrow-btn img {
            width: 40px;
            height: 40px;
            opacity: 1;
            transition: opacity 0.3s;
        }

        .arrow-btn.disabled img {
            opacity: 0.3;
            pointer-events: none;
        }

        .arrow-btn.left {
            left: 0;
            transform: translate(-70%, -50%);
        }

        .arrow-btn.right {
            right: 0;
            transform: translate(70%, -50%);
        }

        .footer {
            background: #FFF2E6;
            padding: 0.75rem 2rem;
            margin-top: auto;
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
            height: 55px;
            /* samain kayak header */
        }

        .footer-content p {
            font-size: 0.8rem;
            color: #333;
        }

        @media (max-width: 1024px) {
            .section-latihan {
                padding: 1rem;
                overflow-x: hidden;
            }

            .section-latihan h2,
            .section-latihan p {
                white-space: normal;
                word-break: break-word;
            }

            .card-container {
                flex-direction: column;
                align-items: center;
                gap: 1.5rem;
            }

            .card {
                width: 100%;
                max-width: 400px;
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

        .progress-bar-wrapper {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
    padding: 0 5px;
}

/* Track abu-abu full background */
.progress-bar-wrapper::before {
    content: "";
    position: absolute;
    top: 50%;
    left: 8px;
    right: 8px;
    height: 4px;
    background-color: #E7E7E7;
    border-radius: 2px;
    z-index: 0;
}

.progress-step {
    display: flex;
    align-items: center;
    position: relative;
    flex: 1;
    z-index: 1;
}

.circle {
    width: 16px;
    height: 16px;
    background-color: #E7E7E7;
    border-radius: 50%;
    position: relative;
    z-index: 2;
    transition: background-color 0.3s ease;
}

.circle.completed {
    background-color: #2A9F6E;
}

.line {
    flex: 1;
    height: 4px;
    background-color: transparent;
    margin: 0 4px;
    border-radius: 2px;
    position: relative;
}

.line.active {
    background-color: #2A9F6E;
}


    </style>
</head>

<body>
    <header>
        <img src="{{ asset('images/Logo.png') }}" class="logo">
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

    <div class="latihan-hero">
        <img src="{{ asset('images/latihan/latihan1.png') }}" alt="GerakIn Latihan">
        <div class="text">
            <h2 style="color: #F26E21; margin-bottom: 0.1rem;">Latihan Harianmu!</h2>
            <h2>Gerak Sekarang, Lihat Progressmu Nanti</h2>
            <p>Ikuti panduan latihan dari pemanasan hingga pendinginan, lalu catat denyut nadimu untuk lacak progres
                kebugaranmu.</p>

            <div class="progress-container">
                <p class="progress-label">
                    <strong>Progres Kamu</strong><br>
                    <span class="progress-text">
                        Hari {{ $hariTerakhir }}/7 untuk selesai
                    </span>
                </p>
                <div class="progress-bar-wrapper">
    @for ($i = 1; $i <= 7; $i++)
        <div class="progress-step">
            <div class="circle {{ $i <= $hariTerakhir ? 'completed' : '' }}"></div>
            @if($i < 7)
                <div class="line {{ $i < $hariTerakhir ? 'active' : '' }}"></div>
            @endif
        </div>
    @endfor
</div>


    </div>
    </div>
    </div>


    <section class="program-section">
        <h3>Program Latihan 7 Hari</h3>
        <p>Ikuti program latihan harian yang dirancang untuk meningkatkan kekuatan, mobilitas, dan daya tahan tubuh
            Anda. Setiap hari punya fokus latihan berbeda, mulai dari cardio, otot tubuh atas & bawah, hingga core.
            Cocok untuk semua level!</p>

        <div class="carousel-wrapper">
            <!-- Tombol Panah Kiri -->
            <button class="arrow-btn left disabled" onclick="scrollCarousel(-1)" id="arrowLeft">
                <img src="{{ asset('images/latihan/icon-car-kiri.png') }}" alt="Kiri">
            </button>

            <!-- Carousel Container -->
            <div class="latihan-carousel" id="latihanCarousel" onscroll="updateArrowState()">
                <!-- === Semua Kartu Latihan Kamu di Sini === -->
                <!-- Card 1 -->
                <div class="latihan-card">
                    <img src="{{ asset('images/latihan/hari1.png') }}" class="lat">
                    <h4><img src="{{ asset('images/latihan/card1.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Hari Ke-1
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card2.png') }}"
                            style="width: 22px; height: 30px; vertical-align: middle; margin-right: 6px;">
                        Full Body Cardio + Mobilitas
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card3.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Tujuan
                    </h4>
                    <p>Meningkatkan detak jantung, membakar kalori, dan mobilisasi sendi.</p>
                    <button class="btn2" onclick="window.location.href='{{ url('/hari1') }}'">Mulai</button>
                </div>

                <!-- Card 2 -->
                <div class="latihan-card">
                    <img src="{{ asset('images/latihan/hari2.png') }}" class="lat">
                    <h4><img src="{{ asset('images/latihan/card1.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Hari Ke-2
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card2.png') }}"
                            style="width: 22px; height: 30px; vertical-align: middle; margin-right: 6px;">
                        Upper Body Strength
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card3.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Tujuan
                    </h4>
                    <p>Melatih otot dada, bahu, dan lengan.</p>
                    <button onclick="window.location.href='{{ url('/hari2') }}'">Mulai</button>
                </div>

                <!-- Card 3 -->
                <div class="latihan-card">
                    <img src="{{ asset('images/latihan/hari3.png') }}" class="lat">
                    <h4><img src="{{ asset('images/latihan/card1.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Hari Ke-3
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card2.png') }}"
                            style="width: 22px; height: 30px; vertical-align: middle; margin-right: 6px;">
                        Lower Body Strength + Core
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card3.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Tujuan
                    </h4>
                    <p>Melatih otot paha, glutes (pinggul), betis, dan perut.</p>
                    <button class="btn2" onclick="window.location.href='{{ url('/hari3') }}'">Mulai</button>
                </div>

                <!-- Card 4 -->
                <div class="latihan-card">
                    <img src="{{ asset('images/latihan/hari4.png') }}" class="lat">
                    <h4><img src="{{ asset('images/latihan/card1.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Hari Ke-4
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card2.png') }}"
                            style="width: 22px; height: 30px; vertical-align: middle; margin-right: 6px;">
                        Aktif Recovery
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card3.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Tujuan
                    </h4>
                    <p>Meningkatkan flesibilitas dan mengurangi ketegangan.</p>
                    <button onclick="window.location.href='{{ url('/hari4') }}'">Mulai</button>
                </div>

                <!-- Card 5 -->
                <div class="latihan-card">
                    <img src="{{ asset('images/latihan/hari5.png') }}" class="lat">
                    <h4><img src="{{ asset('images/latihan/card1.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Hari Ke-5
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card2.png') }}"
                            style="width: 22px; height: 30px; vertical-align: middle; margin-right: 6px;">
                        High Intensity Interval Training
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card3.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Tujuan
                    </h4>
                    <p>Meningkatkan VO₂Max dan membakar lemak.</p>
                    <button class="btn2" onclick="window.location.href='{{ url('/hari5') }}'">Mulai</button>
                </div>

                <!-- Card 6 -->
                <div class="latihan-card">
                    <img src="{{ asset('images/latihan/hari6.png') }}" class="lat">
                    <h4><img src="{{ asset('images/latihan/card1.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Hari Ke-6
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card2.png') }}"
                            style="width: 22px; height: 30px; vertical-align: middle; margin-right: 6px;">
                        Core dan Stabilitas
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card3.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Tujuan
                    </h4>
                    <p>Melatih otot perut dan punggung bawah.</p>
                    <button onclick="window.location.href='{{ url('/hari6') }}'">Mulai</button>
                </div>

                <!-- Card 7 -->
                <div class="latihan-card">
                    <img src="{{ asset('images/latihan/hari7.png') }}" class="lat">
                    <h4><img src="{{ asset('images/latihan/card1.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Hari Ke-7
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card2.png') }}"
                            style="width: 22px; height: 30px; vertical-align: middle; margin-right: 6px;">
                        Istirahat Aktif
                    </h4>
                    <h4><img src="{{ asset('images/latihan/card3.png') }}"
                            style="width: 22px; height: 22px; vertical-align: middle; margin-right: 6px;">
                        Tujuan
                    </h4>
                    <p>Memberi tubuh waktu untuk pulih dan menenangkan otot setelah 6 hari latihan berturut-turut.</p>
                    <button class="btn2" onclick="window.location.href='{{ url('/hari7') }}'">Mulai</button>
                </div>
            </div>

            <!-- Tombol Panah Kanan -->
            <button class="arrow-btn right" onclick="scrollCarousel(1)" id="arrowRight">
                <img src="{{ asset('images/latihan/icon-car-kanan.png') }}" alt="Kanan">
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
        function scrollCarousel(direction) {
            const container = document.getElementById('latihanCarousel');
            const cardWidth = 300 + 16; // lebar + gap antar card, sesuaikan kalau beda
            container.scrollBy({
                left: direction * cardWidth,
                behavior: 'smooth'
            });

            setTimeout(updateArrowState, 300); // kasih jeda biar scroll dulu
        }

        function updateArrowState() {
            const container = document.getElementById('latihanCarousel');
            const leftBtn = document.getElementById('arrowLeft');
            const rightBtn = document.getElementById('arrowRight');

            if (container.scrollLeft <= 0) {
                leftBtn.classList.add('disabled');
            } else {
                leftBtn.classList.remove('disabled');
            }

            if (container.scrollLeft + container.clientWidth >= container.scrollWidth - 5) {
                rightBtn.classList.add('disabled');
            } else {
                rightBtn.classList.remove('disabled');
            }
        }

        window.addEventListener('DOMContentLoaded', updateArrowState);
    </script>

</body>

</html>
