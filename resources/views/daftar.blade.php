<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - GerakIn</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'poppins';
            background-color: #f5f5f5;
            height: 100vh;
            width: 100%;
            display: flex;
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            height: 100vh;
            overflow: hidden;
        }

        .login-left {
            background-color: #FF7A00;
            width: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            border-top-right-radius: 30px;
            border-bottom-right-radius: 30px;
        }

        .login-left img {
            width: 60%;
            max-width: 500px;
        }

        .login-right {
            width: 50%;
            background-color: white;
            display: flex;
            justify-content: center;   /* horizontal center */
            align-items: center;       /* vertical center */
            height: 100vh;
            overflow: auto;
            padding: 20px;
        }

        .login-form img.logo {
            width: 350px;
            margin: 0 auto 20px;
            display: block;
            margin-bottom: 0px;
        }

        .login-form h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #000000ff;
            text-align: center;
            font-family: 'poppins';
        }

        .form-group {
            margin-bottom: 0rem;
            margin-top: 0rem;
            padding: 0;
        }

        .login-form label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.3rem;
            font-size: 0.95rem;
        }

        .login-form input,
        .login-form select {
            width: 100%;
            padding: 0.75rem;
            margin-bottom: 1rem;
            border: 1.5px solid #ccc;
            border-radius: 30px;
            font-family: 'Poppins';
            border-color: #FFCB99;
        }

        .form-group input:focus {
            outline: none;
            border-color: #F64C4C;
        }

        .form-group select {
            width: 100%;
            padding: .75rem;
            border: 1.5px solid #ccc;
            border-radius: 30px;
            font-family: 'Poppins';
            border-color: #FFCB99;
        }

        .form-group select:focus {
            outline: none;
            border-color: #F64C4C;
        }

        .login-btn {
            width: 40%;
            padding: .55rem;
            background-color: #F27219;
            color: white;
            border: 1.5px solid #F27219;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            margin: 1rem auto; 
            margin-top: 2rem;
            text-align: center;
            display: block;
        }

        .login-btn:hover {
            background-color: white;
            color: #ffffffff;
            border: 1.5px solid #F27219;
            color: #F27219;
        }

        .text-center {
            text-align: center;
            margin-top: 1rem;
            font-size: 0.9rem;
        }

        .text-center a {
            color: #FF6B00;
            font-weight: bold;
        }

        .text-center a:hover {
            text-decoration: underline;
        }

        .custom-select {
            background-color: white;
            border: 1.5px solid #FFCB99;
            border-radius: 20px;
            padding: 12px 16px;
            width: 100%;
            font-size: 14px;
            cursor: pointer;  
            color: #000000;
        }

        .custom-select:focus {
            outline: none;
            border-color: #F64C4C;
        }

        .inline-inputs {
            display: flex;
            gap: 10px;
        }

        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 16px;
            border: 1.5px solid #FFCB99;
            border-radius: 30px;
            font-family: 'Poppins';
        }

        .inline-inputs select{
            border: 1.5px solid #FFCB99;
            border-radius: 30px;
            font-family: 'Poppins';
        }

        .inline-inputs select:focus {
            outline: none;
            border-color: #F64C4C;
        }

        .input-eye-container {
            position: relative;
            width: 100%;
        }

        .input-eye-container input {
            width: 100%;
            padding: 12px;
            border: 1.5px solid #FFCB99;
            border-radius: 30px;
            font-size: 14px;
        }

        .eye-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            font-size: 18px;
            user-select: none;
        }

        .eye-icon svg {
            width: 20px;
            height: 20px;
        }

        
        .login-form h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #000000ff;
            text-align: center;
            font-family: 'poppins';
        }

        .logo {
            width: 350px;
            margin: 0 auto 10px;
            display: block;
        }

        .login-form {
            display: flex;
            flex-direction: column;
            height: 100%;
            width: 70%;
            max-width: 600px;
        }

        .form-scroll-area {
            flex: 1;
            overflow-y: auto;
            padding: 10px 20px;
        }

        .form-fixed-footer {
            padding: 10px 20px;
            border-top: 1px solid #eee;
            background: white;
        }

        .form-footer {
            margin-top: auto;
            position: sticky;
            bottom: 0;
            background-color: white;
            padding-top: 5px;
            padding-bottom: 5px;
            text-align: center;
            width: 100%;
            z-index: 10;
            border-top: 1px solid #ddd;
        }

        .text-center {
            font-size: 0.9rem;
            margin-top: 0.5rem;
        }

        .text-center a {
            color: #FF6B00;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 1024px) {
        .login-form {
            width: 85%;
        }

        .login-left img {
            width: 80%;
        }
        }

        @media (max-width: 768px) {
        body {
            flex-direction: column;
        }

        .login-wrapper {
            flex-direction: column;
        }

        .login-left,
        .login-right {
            width: 100%;
            height: auto;
            border-radius: 0;
        }

        .login-left {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
            padding: 30px 10px;
        }

        .login-right {
            padding: 30px 15px;
        }

        .login-form {
            width: 100%;
            max-width: 100%;
        }

        .login-form img.logo {
            width: 250px;
        }

        .inline-inputs {
            flex-direction: column;
        }

        .login-btn {
            width: 80%;
        }
        }

        @media (max-width: 480px) {
        .login-form img.logo {
            width: 200px;
        }

        .login-form h2 {
            font-size: 1.2rem;
        }

        .login-btn {
            width: 100%;
            font-size: 0.9rem;
        }

        .text-center {
            font-size: 0.8rem;
        }
        }

    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-left">
            <img src="{{ asset('images/daftar.png') }}" class="daftar">
        </div>

    <div class="login-right">
        <div class="login-form">
            <img src="{{ asset('images/Logo.png') }}" class="logo">
        <div class="form-scroll-area">
            <h2>Daftar</h2>
            <form id="form-daftar" action="{{ route('daftar.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="nama">Nama Lengkap<span style="color:red;">*</span></label>
                <input type="nama" name="nama" id="nama" placeholder="Masukkan nama lengkap" required>
            </div>
            <div class="form-group">
                <label for="umur">Umur<span style="color:red;">*</span></label>
                <input type="umur" name="umur" id="umur" placeholder="Masukkan usiamu" required>
            </div>
            <div class="form-group">
                <label for="gender">Jenis Kelamin<span style="color: red;">*</span></label>
                <select id="gender" name="gender" required class="custom-select">
                    <option value="" disabled selected hidden>Pilih jenis kelamin</option>
                    <option value="Laki-laki">Laki-laki</option>
                    <option value="Perempuan">Perempuan</option>
                </select>
            </div>
            <div class="form-group">
                <label for="activity">Tingkat Aktivitas<span style="color: red;">*</span></label>
                <select id="activity" name="activity" required class="custom-select">
                    <option value="" disabled selected hidden>Pilih tingkat aktivitas</option>
                    <option value="Pemula">Pemula</option>
                    <option value="Aktif">Aktif</option>
                </select>
            </div>
            <div class="inline-inputs">
                <div>
                    <label>Berat Badan (kg)<span style="color: red;">*</span></label>
                    <input type="text" name="bb" placeholder="Berat badan" required>
                </div>
                <div>
                    <label>Tinggi Badan (m)<span style="color: red;">*</span></label>
                    <input type="text" name="tb" placeholder="Tinggi badan" required>
                </div>
            </div>
            <div class="form-group">
                <label for="tujuan">Tujuan<span style="color:red;">*</span></label>
                <textarea name="goal" rows="2" placeholder="Apa tujuan utamamu berlatih?" required></textarea>
            </div>
            <div class="form-group">
                <label for="email">Email<span style="color:red;">*</span></label>
                <input type="email" name="email" id="email" placeholder="Masukkan email" required>
            </div>
            <div class="form-group">
                <label for="password">Password<span style="color:red;">*</span></label>
                <div class="input-eye-container">
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                    <span class="eye-icon" onclick="togglePassword()" id="toggleEye">
                        <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.7 8.3 1 12c1.7 3.7 6 7.5 11 7.5s9.3-3.8 11-7.5c-1.7-3.7-6-7.5-11-7.5zm0 13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-9a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z"/></svg>
                    </span>
                </div>
            </div>
            
        </form>
      </div>
    <div class="form-fixed-footer">
        <button type="submit" form="form-daftar" class="login-btn">Daftar</button>
    <div class="text-center">Sudah punya akun? <a href="/">Masuk</a></div>
  </div>
</div>
    </div>
  </div>
</div>
    <script>
    function togglePassword() {
      const input = document.getElementById("password");
      const eye = document.getElementById("toggleEye");

      if (input.type === "password") {
        input.type = "text";
        eye.innerHTML = `
          <!-- Mata tertutup -->
          <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.7 8.3 1 12c.5 1 1.1 2 1.9 2.9l-1.3 1.3 1.4 1.4 1.3-1.3c1.8 1.6 4 2.7 6.7 2.7 5 0 9.3-3.8 11-7.5-.6-1.3-1.5-2.5-2.5-3.6l1.3-1.3-1.4-1.4-1.3 1.3c-1.8-1.6-4-2.7-6.7-2.7-1.5 0-2.9.4-4.2 1l1.4 1.4A5.4 5.4 0 0 1 12 7c3 0 5.5 2.5 5.5 5.5 0 1-.3 1.9-.8 2.7l1.4 1.4c.8-.9 1.4-1.9 1.9-2.9C21.3 8.3 17 4.5 12 4.5z"/></svg>
        `;
      } else {
        input.type = "password";
        eye.innerHTML = `
          <!-- Mata terbuka -->
          <svg id="eyeOpen" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.7 8.3 1 12c1.7 3.7 6 7.5 11 7.5s9.3-3.8 11-7.5c-1.7-3.7-6-7.5-11-7.5zm0 13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-9a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z"/></svg>
        `;
      }
    }
    </script>
</body>
</html>
