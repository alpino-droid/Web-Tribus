<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang Kembali - Tribus</title>
    <link rel="stylesheet" href="./css copy/main.css"> <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Roboto:wght@400;500&display=swap" rel="stylesheet">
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
                <p>Masukkan Detail anda</p>
            </header>

            <form>
                <div class="input-group">
                    <input type="email" id="email" placeholder="Email" required>
                </div>

                <div class="input-group">
                    <input type="password" id="password" placeholder="Password" required>
                </div>

                 <div class="input-group">
                    <input type="password" id="password" placeholder=" Masukkan Ip address" required>
                </div>

                <div class="login-options">
                    <label class="checkbox-container">
                        <input type="checkbox">
                        <span class="checkmark"></span>
                        Lihat
                    </label>
                    
                </div>

                <button type="submit" class="btn btn-login" name="submit"><a href="../../../page_atmin/atmin-dasbor/atmin.html" style="color: #fff;">Login</a></button></a>

                <div class="google-login">
                    <button type="button" class="btn btn-google">
                        <img src="https://img.icons8.com/color/16/000000/google-logo.png" alt="Google icon"/>
                        Login with Google
                    </button>
                </div>
            </form>

            <footer>
                <p>Sudah punya akun? <a href="../Login/wilayah.html" class="signup-link">Sign in</a></p>
            </footer>
        </div>
    </div>
</body>
</html>