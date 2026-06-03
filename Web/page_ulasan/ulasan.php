<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ulasan | TRIBUS</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f5f5;
        }

        /* MAIN CONTENT */
        .ulasan-container {
            max-width: 1200px;
            margin: 50px auto;
            padding: 0 20px;
        }

        .ulasan-grid {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 40px;
        }

        /* FORM CARD */
        .form-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-card h2 {
            font-size: 24px;
            font-weight: 700;
            color: #b7a379;
            margin-bottom: 25px;
            border-left: 4px solid #b7a379;
            padding-left: 15px;
        }

        .rating-options {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        .radio-group {
            display: flex;
            gap: 25px;
            flex-wrap: wrap;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            padding: 8px 18px;
            background: white;
            border-radius: 30px;
            border: 1px solid #ddd;
            transition: all 0.3s;
        }

        .radio-label:hover {
            border-color: #b7a379;
            background: #fef9f0;
        }

        .radio-label input {
            accent-color: #b7a379;
            width: 18px;
            height: 18px;
        }

        .form-group textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            font-family: 'Inter', sans-serif;
            font-size: 14px;
            resize: vertical;
        }

        .form-group textarea:focus {
            outline: none;
            border-color: #b7a379;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: #b7a379;
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
            margin-top: 15px;
        }

        .btn-submit:hover {
            background: #9e8a62;
        }

        /* REVIEWS CARD */
        .reviews-card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .reviews-card h2 {
            font-size: 24px;
            font-weight: 700;
            color: #b7a379;
            margin-bottom: 25px;
            border-left: 4px solid #b7a379;
            padding-left: 15px;
        }

        .review-list {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .review-item {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            transition: transform 0.2s;
        }

        .review-item:hover {
            transform: translateX(5px);
        }

        .review-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 12px;
        }

        .avatar {
            width: 50px;
            height: 50px;
            background: #b7a379;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 18px;
            color: white;
        }

        .reviewer-info h4 {
            font-weight: 700;
            color: #333;
            font-size: 15px;
        }

        .reviewer-info .username {
            color: #b7a379;
            font-size: 12px;
        }

        .rating-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin: 10px 0;
        }

        .rating-badge.bagus {
            background: #d4edda;
            color: #155724;
        }

        .rating-badge.lumayan {
            background: #fff3cd;
            color: #856404;
        }

        .rating-badge.perbaikan {
            background: #f8d7da;
            color: #721c24;
        }

        .review-text {
            color: #555;
            font-size: 14px;
            line-height: 1.6;
        }
            footer {
    display: grid;
    grid-template-columns: repeat(1 3fr);
    background: #b7a379;
    color: #fff;
    text-align: center;
    align-items: center;
    padding: 20px;
    margin-top: 100px;
    background-position-y: absolute;
    background-image: url(../images/image\ 16.png);
    background-repeat: no-repeat;
    background-size: 700px;
    background-position-y: -150px;
    background-position-x: 1205px;
}
.lus1 {
    display: flex;
    flex-direction: column;
    justify-content: flex-start;
    text-align: justify;
}
.lus2 {
    display: flex;
    transform: translatey(-75px);
    flex-direction: column;
    justify-content: flex-start;
    text-align: justify;
    margin-left: 550px;
}
.ayam {
    display: flex;
    transform: translatey(-5000px);
    flex-direction: column;
    justify-content: flex-end;
    text-align: right;
    height: 414px;
    width: 1440px;
    overflow: hidden;
    height: 80%;
    width: auto ;
}

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .ulasan-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER - SAMA PERSIS DENGAN LANDING PAGE -->
    <header>
        <a href="../landing_page/landing-page.php"><IMG id="logo" SRC="IMAGES/lomgo.png" height="80px" width="80px"></a>
        <nav>
            <ul>
                <li><a href="../page_login/Login/wilayah.html">Login</a></li>
                <li><a href="../page_tentang-kami/tentang.html">Tentang</a></li>
                <li><a href="../page_faqs/faq.html">FAQs</a></li>
                <li><a href="../page_forum-diskusi/forum-diskusi.php">Diskusi</a></li>
            </ul>
        </nav>
    </header>

    <div class="ulasan-container">
        <div class="ulasan-grid">
            <!-- FORM KIRIM ULASAN -->
            <div class="form-card">
                <h2>Bagaimana tanggapanmu?</h2>
                <form method="post" action="proses.php">
                    <div class="rating-options">
                        <div class="radio-group">
                            <label class="radio-label">
                                <input type="radio" name="rating" value="Bagus"> 😊 Bagus
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="rating" value="Lumayan"> 😐 Lumayan
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="rating" value="Perlu Perbaikan"> 😞 Perlu Perbaikan
                            </label>
                        </div>
                    </div>

                    <div class="form-group">
                        <textarea name="komentar" rows="5" placeholder="Tulis ulasan Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" name="submit" class="btn-submit">Kirim Ulasan</button>
                </form>
            </div>

            <!-- DAFTAR ULASAN -->
            <div class="reviews-card">
                <h2>Ulasan Pengunjung</h2>
                <div class="review-list">
                    <div class="review-item">
                        <div class="review-header">
                            <div class="avatar">N</div>
                            <div class="reviewer-info">
                                <h4>Noordin M.</h4>
                                <span class="username">@noordin.m</span>
                            </div>
                        </div>
                        <div class="rating-badge bagus">Bagus</div>
                        <p class="review-text">Sudah lebih dari cukup dalam penyampaian berbagai suku di Indonesia.</p>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div class="avatar">B</div>
                            <div class="reviewer-info">
                                <h4>Basril Kardus</h4>
                                <span class="username">@basril.k</span>
                            </div>
                        </div>
                        <div class="rating-badge perbaikan">Perlu Perbaikan</div>
                        <p class="review-text">Lemot saat masuk website.</p>
                    </div>

                    <div class="review-item">
                        <div class="review-header">
                            <div class="avatar">A</div>
                            <div class="reviewer-info">
                                <h4>Aziz775</h4>
                                <span class="username">@aziz775</span>
                            </div>
                        </div>
                        <div class="rating-badge perbaikan">Perlu Perbaikan</div>
                        <p class="review-text">Konten suku yang kurang lengkap.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- FOOTER - SAMA PERSIS DENGAN LANDING PAGE -->
    <footer>
        <div>
            <div class="lus1">
                <img src="images/logo.png" alt="logo_tribus" style="
                    width: 250px;
                    height: 125px;
                    object-fit: cover;
                    position: relative;
                ">
                <p style="padding-left: 40px;"><b>BANTUAN</b></p>
                <a href="../page_tentang/coab.html"><p style="padding-left: 40px; color: #fff;">Hubungi Kami</p></a>
                <a href="../page_faqs/faq.html"><p style="padding-left: 40px; color: #fff;">FAQs</p></a>
                <a href="../page_ulasan/ulasan.html"><p style="padding-left: 40px; color: #fff;">Rating</p></a>
            </div>
            <div class="lus2">
                <p>Visi</p>
                <p>Visi kami adalah ingin semua orang dapat<br> mengetahui berbagai macam suku Di <br>Indonesia</p>
            </div>
            <div calss="ayam">
               
            </div>
            <p style="transform: translateY(10px);">&copy; Hak Cipta Tribus. Semua hak dilindungi.</p>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>