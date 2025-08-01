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
            display: flex;
        }

        html, body {
            height: 100%;
        }

        /* DESKTOP DEFAULT */
        .login-wrapper {
            display: flex;
            flex-direction: row;
            width: 100%;
            height: 100vh;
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
            max-width: 300px;
            height: auto;
            display: block;
        }

        .login-right {
            width: 50%;
            background-color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow-y: auto;
            padding: 2rem;
        }

        .login-form {
            width: 100%;
            max-width: 400px;
        }

        /* TABLET */
        @media screen and (max-width: 768px) {
            .login-wrapper {
                flex-direction: column;
                height: auto;
                min-height: 100vh;
            }

            .login-left {
                width: 100%;
                height: auto;
                padding: 5.5rem 1rem;
                border-radius: 0;
            }

            .login-left img {
                width: 50%;
                height: auto;
                max-width: 200px;
            }

            .login-right {
                width: 100%;
                height: auto;
                padding: 2rem 1rem;
            }

            .login-form {
                width: 100%;
                max-width: none;
            }
        }

        /* MOBILE */
        @media screen and (max-width: 480px) {
            .login-left img {
                width: 70%;
                max-width: 160px;
            }

            .login-form img.logo {
                width: 70%;
            }

            .login-form h2 {
                font-size: 1.3rem;
                text-align: center;
            }

            .login-btn,
            .login-btn2 {
                width: 80%;
                margin: 0 auto;
                display: block;
            }
        }


        .login-form img.logo {
            width: 350px;
            margin: 0 auto 20px;
            display: block;
        }

        .login-form h2 {
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
            color: #000000ff;
            text-align: center;
            font-family: 'poppins';
        }

        .form-group {
            margin-bottom: 1rem;
            
        }

        .form-group label {
            display: block;
            font-weight: 500;
            margin-bottom: .5rem;
        }

        .form-group input {
            width: 100%;
            padding: .75rem;
            border: 1.5px solid #ccc;
            border-radius: 30px;
            font-family: 'poppins';
            border-color: #FFCB99;
        }

        .form-group input:focus {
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

        .login-btn2 {
            width: 40%;
            padding: .55rem;
            background-color: white;
            color: #F27219;
            border-radius: 30px;
            cursor: pointer;
            font-weight: bold;
            margin: 1rem auto; 
            margin-top: 1rem;
            text-align: center;
            display: block;
            text-decoration: underline;
            border: 1.5px solid #ffffffff;;
        }

        .login-btn2:hover {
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

        
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-left">
            <!-- Ganti src sesuai lokasi ilustrasi -->
            <img src="{{ asset('images/masuk.png') }}" class="masukk">
        </div>
        <div class="login-right">
            <div class="login-form">
                <img src="{{ asset('images/Logo.png') }}" class="logo">
                <h2>Masuk</h2>
                <form action="{{ url('/') }}" method="POST">
                    @csrf
                    @if(session('success'))
                        <div style="color: orange; text-align: center; margin-bottom: 1rem;">
                            {{ session('success') }}
                        </div>
                    @endif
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
                    <button  type="submit" class="login-btn">Masuk</button>
                </form>
                
                <button type="button" class="login-btn2" onclick="window.location.href='/daftar'">Daftar</button>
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
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M12 4.5C7 4.5 2.7 8.3 1 12c.5 1 1.1 2 1.9 2.9l-1.3 1.3 1.4 1.4 1.3-1.3c1.8 1.6 4 2.7 6.7 2.7 
                5 0 9.3-3.8 11-7.5-.6-1.3-1.5-2.5-2.5-3.6l1.3-1.3-1.4-1.4-1.3 1.3c-1.8-1.6-4-2.7-6.7-2.7-1.5 
                0-2.9.4-4.2 1l1.4 1.4A5.4 5.4 0 0 1 12 7c3 0 5.5 2.5 5.5 5.5 0 1-.3 1.9-.8 2.7l1.4 1.4c.8-.9 
                1.4-1.9 1.9-2.9C21.3 8.3 17 4.5 12 4.5z"/>
            </svg>`;
        } else {
            input.type = "password";
            eye.innerHTML = `
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M12 4.5C7 4.5 2.7 8.3 1 12c1.7 3.7 6 7.5 11 7.5s9.3-3.8 11-7.5c-1.7-3.7-6-7.5-11-7.5zm0 
                13a5.5 5.5 0 1 1 0-11 5.5 5.5 0 0 1 0 11zm0-9a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7z"/>
            </svg>`;
        }
        }
    </script>

</body>
</html>