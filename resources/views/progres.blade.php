<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Kebugaranmu</title>
    <link rel="stylesheet" href="{{ asset('css/progress.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>
    <header>
        <img src="{{ asset('images/Logo.png') }}" class="logo">
        <nav>
            <a href="/home">Home</a>
            <a href="/latihan" >Latihan</a>
            <a href="/progres"class="active">Progres</a>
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

    <div class="container">

        <div class="section">
            <div class="header-content">
                <div>
                    <h2>Hasil Kebugaranmu</h2>
                    <p>Selamat! Kamu telah menyelesaikan program latihan 7 hari bersama <span
                            style="color: #F68026; font-weight: 700">GerakIn</span>.<br> Sekarang saatnya melihat hasil dari konsistensimu di
                        sini.
                    </p>
                </div>
                <form method="GET" action="{{ url('/progres') }}">
                    <label>
                        <img src="{{ asset('images/icon-pro15.png') }}" alt="Calendar Icon">
                        <select name="week" onchange="this.form.submit()">
                            @foreach ($mingguList as $minggu)
                                <option value="{{ $minggu['minggu'] }}" 
                                    {{ $latestWeek == $minggu['minggu'] ? 'selected' : '' }}>
                                    Minggu Ke {{ $minggu['minggu'] }} ({{ $minggu['tanggal_mulai'] }} - {{ $minggu['tanggal_akhir'] }})
                                </option>
                            @endforeach
                        </select>
                    </label>
                </form>
            </div>


            <div class="flex">
                
                <div class="chart" style="flex: 2; padding: 1rem; border-radius: 10px; background: #EFFAF4;">
                <h3 style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 8px; flex: 2;">
                    <img src="{{ asset('images/icon-pro17.png') }}" style="width: 27px; height: 27px;">
                    Bagaimana Denyut Jantungmu Berkembang Setiap Hari
                </h3>

                <canvas id="heartRateChart" width="400" height="200"></canvas>

                </div>
                <div class="vo2max" style="flex: 1;">
                <h3 class="vo2max-title">
                    <img src="{{ asset('images/vomax.png') }} " style="width: 27px; height: 27px; display: coloumn; justify-content: center;" >
                    VO₂Max Kamu
                </h3>
                    <p>VO₂Max menunjukkan seberapa efisien tubuhmu menggunakan oksigen saat latihan. Semakin tinggi
                        angkanya, semakin baik daya tahan kardiorespirasimu.</p>
                    <div class="gen_age">
                    <div class="badge {{ $user->gender == 'Perempuan' ? 'female' : 'male' }}">
                        <img src="{{ asset($user->gender == 'Perempuan' ? 'images/cewe.png' : 'images/cowo.png') }}" 
                            alt="{{ $user->gender }}" style="width: 19px; height: 19px;">
                        {{ $user->gender == 'Perempuan' ? 'Perempuan' : 'Laki-laki' }}
                    </div>
                    <div class="badge age">
                            <img src="{{ asset('images/age.png') }}" style="width: 19px; height: 19px;">
                            {{ $user->umur }} Tahun
                        </div>
                    </div>
                    <div class="gen_age">
                    <div class="badge hasil_vo">
                        <img src="{{ asset('images/vomax.png') }}" alt="VO₂Max Icon" class="icon-vo2max">
                        {{ $vo2max ? number_format($vo2max, 1) : '0.0' }} ml/kg/min
                    </div>
                    </div>
                    <img src="{{ asset('images/parameter.png') }}" class="skala">

                    <p class="small-text">VO₂Max kamu berada di kategori <strong>{{ $kategori ?? '-' }}</strong>.</p>
                </div>
            </div>
            <p class="small-text">
                <img src="{{ asset('images/pin.png') }}" class="pin">
                Hasil VO₂Max hanya dihitung dari denyut jantung yang kamu input di Hari ke-7.
            </p>
        </div>

        <div class="section flex bmi-section">
            <div class="bmi-box">
                <h3 class="title-bmi">
                    <img src="{{ asset('images/bmiii.png') }}" alt="BMI Icon" class="icon-bmi">
                    Komposisi Tubuhmu (BMI)
                </h3>
                <p class="desc-text"><strong>Body Mass Index</strong> atau <strong>Indeks Massa Tubuh</strong> membantu memahami apakah
                    berat badanmu sudah seimbang dengan tinggi badan.</p>
                <p class="desc-text">Berdasarkan data yang kamu masukkan saat mendaftar:</p>

                <div class="badge-group">
                    <div class="badge-pink">
                        <img src="{{ asset('images/Height.png') }}" alt="Tinggi Badan Icon" class="icon-badge">
                        {{ $user->tb }} m
                    </div>
                    <div class="badge-blue">
                        <img src="{{ asset('images/Weighing.png') }}" alt="Berat Badan Icon" class="icon-badge">
                        {{ $user->bb }} kg
                    </div>
                    
                </div><p>Maka, berikut hasil perhitungan BMI-mu:</p>

                <div class="bmi-result-box">
                    <div class="bmi-result-content">
                        <img src="{{ asset('images/bmiii.png') }}" class="icon-badge" alt="BMI Icon">
                        <h3>{{ $bmi ? number_format($bmi, 1) : '-' }}</h3>
                    </div>
                </div>
                
                <p class="desc-text">
                    Hasilnya, kamu berada di kategori 
                    <strong class="bmi-kategori">
                        <img src="{{ asset('images/Component 1.png') }}" alt="BMI Icon" class="icon-badge">
                        {{ $bmiKategori }}
                    </strong>.<br>
                    Berat badanmu saat ini <strong>seimbang</strong> terhadap tinggi badanmu. Kondisi ini memberi tubuhmu
                    pondasi sehat untuk terus bergerak aktif dan berkembang.
                </p>
            </div>

            <div class="bmi-chart">
                <h3 class="title-bmi">
                    <img src="{{ asset('images/BMI skala.png') }}" alt="Interpretasi BMI Icon" class="icon-title">
                    Interpretasi BMI
                </h3>
                <img src="{{ asset('images/bmi.png') }}" alt="BMI Grafik" class="grafik">

                <p class="source-text">
                    Sumber: <a href="https://www.usz.ch/en/bmi-calculator/" target="_blank" rel="noopener noreferrer">USZ</a>
                </p>

                <p class="small-text">
                    <img src="{{ asset('images/pin.png') }}" class="pin"> 
                    Tinggi atau beratmu berubah? Yuk, update di 
                    <a href="/profil" class="highlight">Profil</a>
                </p>
            </div>

        </div>

        <!-- <div class="start-section">
            <div class="start-content">
                <img src="{{ asset('images/Running.png') }}" alt="Run Icon" class="start-icon">
                <div class="start-text">
                    
                    Sudah siap memulai minggu latihan baru?
                </div>
                <button class="start-btn">Mulai Lagi</button>
            </div>
        </div> -->
    </div>
    <footer class="footer">
        <div class="footer-content">
            <img src="{{ asset('images/Logo.png') }}" alt="GerakIn Logo">
            <p>&copy; 2025 GerakIn. All rights reserved</p>
        </div>
    </footer>
</body>




<script>
    const ctx = document.getElementById('heartRateChart').getContext('2d');

    // Ambil data BPM dari Laravel (isi dengan 0 jika tidak ada data)
    const bpmData = @json(array_values($bpmData));


    new Chart(ctx, {
        type: 'line',
        data: {
            labels: ['Hari ke 1', 'Hari ke 2', 'Hari ke 3', 'Hari ke 4', 'Hari ke 5', 'Hari ke 6', 'Hari ke 7'],
            datasets: [{
                label: 'BPM',
                data: Object.values(bpmData),
                borderColor: '#F27219',
                backgroundColor: 'rgba(242, 114, 25, 0.08)',
                tension: 0.4,
                fill: true,
                pointRadius: 5,
                pointBackgroundColor: '#F27219'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: false,
                    ticks: {
                        stepSize: 10
                    }
                }
            }
        }
    });
</script>
