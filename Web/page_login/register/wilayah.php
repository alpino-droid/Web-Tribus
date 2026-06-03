<?php
include '../../koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Tribus</title>
    <link rel="stylesheet" href="./css/main.css">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
    <style>
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        .input-group input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.3s;
        }

        .input-group input:focus {
            outline: none;
            border-color: #b7a379;
        }

        .toggle-password {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            background: none;
            border: none;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: opacity 0.3s;
        }

        .toggle-password:hover {
            opacity: 0.7;
        }

        .toggle-password svg {
            width: 20px;
            height: 20px;
            stroke: #999;
            transition: stroke 0.3s;
        }

        .toggle-password:hover svg {
            stroke: #b7a379;
        }

        .login-options {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            cursor: pointer;
            font-size: 14px;
            color: #666;
        }

        .checkbox-container input {
            margin-right: 8px;
            cursor: pointer;
        }

        .password-match {
            font-size: 12px;
            margin-top: 5px;
            display: none;
        }

        .password-match.match {
            color: green;
            display: block;
        }

        .password-match.not-match {
            color: red;
            display: block;
        }

        .btn-login {
            width: 100%;
            padding: 12px;
            background-color: #b7a379;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-login:hover {
            background-color: #8b6b4a;
        }

        .btn-google {
            width: 100%;
            padding: 12px;
            background-color: white;
            color: #555;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background-color 0.3s;
        }

        .btn-google:hover {
            background-color: #f5f5f5;
        }

        footer {
            text-align: center;
            margin-top: 20px;
        }

        .signup-link {
            color: #b7a379;
            text-decoration: none;
        }

        .signup-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="map-section">
            <div class="logo">Tribus</div>
            <div class="map-placeholder"></div>
        </div>

        <div class="form-section">
            <header>
                <h1>Selamat datang</h1>
                <p>Daftarkan akun anda</p>
            </header>

            <form action="proses.php" method="POST" onsubmit="return validateForm()">
                <div class="input-group">
                    <input type="email" id="email" placeholder="Email" name="email" required>
                </div>

                <div class="input-group">
                    <input type="text" id="username" placeholder="Username" name="username" required>
                </div>

                <div class="input-group">
                    <input type="password" id="password" placeholder="Password" name="password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('password')" id="togglePasswordBtn">
                        <!-- Default: Mata Tertutup -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                </div>

                <div class="input-group">
                    <input type="password" id="confirm_password" placeholder="Konfirmasi Password" required>
                    <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')" id="toggleConfirmBtn">
                        <!-- Default: Mata Tertutup -->
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                            <line x1="1" y1="1" x2="23" y2="23"></line>
                        </svg>
                    </button>
                    <div id="passwordMatchMsg" class="password-match"></div>
                </div>

                

                <button type="submit" class="btn btn-login" name="submit">Register</button>

                <div class="google-login">
                    <button type="button" class="btn btn-google">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 48 48">
                            <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"/>
                            <path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"/>
                            <path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"/>
                            <path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"/>
                        </svg>
                        Daftar dengan Google
                    </button>
                </div>
            </form>

            <footer>
                <p>Sudah punya akun? <a href="../Login/wilayah.php" class="signup-link">Sign in</a></p>
            </footer>
        </div>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('confirm_password');
        const msgDiv = document.getElementById('passwordMatchMsg');
        const togglePasswordBtn = document.getElementById('togglePasswordBtn');
        const toggleConfirmBtn = document.getElementById('toggleConfirmBtn');

        // SVG Mata Terbuka
        const eyeOpenSVG = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                <circle cx="12" cy="12" r="3"></circle>
                            </svg>`;

        // SVG Mata Tertutup
        const eyeOffSVG = `<svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                                <line x1="1" y1="1" x2="23" y2="23"></line>
                            </svg>`;

        // Fungsi toggle password untuk input tertentu
        function togglePassword(inputId) {
            const input = document.getElementById(inputId);
            const btn = inputId === 'password' ? togglePasswordBtn : toggleConfirmBtn;
            
            if (input.type === 'password') {
                input.type = 'text';
                btn.innerHTML = eyeOpenSVG;
            } else {
                input.type = 'password';
                btn.innerHTML = eyeOffSVG;
            }
        }

        // Fungsi toggle semua password
        function toggleAllPasswords() {
            const checkbox = document.getElementById('showPasswordCheckbox');
            const isChecked = checkbox.checked;
            
            if (isChecked) {
                passwordInput.type = 'text';
                confirmInput.type = 'text';
                togglePasswordBtn.innerHTML = eyeOpenSVG;
                toggleConfirmBtn.innerHTML = eyeOpenSVG;
            } else {
                passwordInput.type = 'password';
                confirmInput.type = 'password';
                togglePasswordBtn.innerHTML = eyeOffSVG;
                toggleConfirmBtn.innerHTML = eyeOffSVG;
            }
        }

        // Cek kecocokan password
        function checkPasswordMatch() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (confirm.length === 0) {
                msgDiv.className = 'password-match';
                msgDiv.style.display = 'none';
            } else if (password === confirm) {
                msgDiv.className = 'password-match match';
                msgDiv.textContent = '✓ Password cocok';
                msgDiv.style.display = 'block';
            } else {
                msgDiv.className = 'password-match not-match';
                msgDiv.textContent = '✗ Password tidak cocok';
                msgDiv.style.display = 'block';
            }
        }

        // Validasi form sebelum submit
        function validateForm() {
            const password = passwordInput.value;
            const confirm = confirmInput.value;
            
            if (password !== confirm) {
                alert('Password dan Konfirmasi Password tidak cocok!');
                return false;
            }
            
            if (password.length < 6) {
                alert('Password minimal 6 karakter!');
                return false;
            }
            
            return true;
        }

        // Event listener untuk cek kecocokan password
        passwordInput.addEventListener('keyup', checkPasswordMatch);
        confirmInput.addEventListener('keyup', checkPasswordMatch);
    </script>
</body>
</html>