<?php
include '../koneksi.php';

// Ambil data suku Jawa, Sunda, Batak
$query = "SELECT * FROM suku WHERE LOWER(nama_suku) IN ('jawa', 'sunda', 'batak')";
$result = mysqli_query($conn, $query);

$dataSuku = [];
while ($row = mysqli_fetch_assoc($result)) {
    $dataSuku[$row['nama_suku']] = $row;
}

// Ambil semua data suku untuk slider
$query2 = "SELECT * FROM suku ORDER BY id ASC";
$result2 = mysqli_query($conn, $query2);

$allSuku = [];
while ($row = mysqli_fetch_assoc($result2)) {
    $allSuku[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TRIBUS</title>
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">
    <style>
        .error-image {
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 150px;
            color: #999;
            font-size: 14px;
        }
    </style>
</head>
<body>

   <header>
        <a href=".././landing_page/landing-page.php"><IMG id="logo" SRC="IMAGES/logo (2).png" height="80px" width="80px"></a>
        <nav>
            <ul>
                <li><a href="../page_login/Login/wilayah.php">Login</a></li>
                <li><a href="../page_tentang/coab.html">Tentang</a></li>
                <li><a href="../page_faqs/faq.html">FAQs</a></li>
                <li><a href="../page_forum-diskusi/forum-diskusi.php">Diskusi</a></li>
            </ul>
        </nav>
    </header>

    <!-- HERO SECTION - SLIDER BERGANTI GAMBAR -->
    <div class="hero-section" id="hero-section-home">
        <div class="hero-slider-container">
            <div class="hero-slides" id="heroSlides">
                <div class="hero-slide">
                    <img src="images/hero/betawi.jpg" alt="Peta Indonesia 1">
                    <div class="hero-caption">
                        <h1>Jelajahi Kekayaan Budaya Indonesia</h1>
                        <p>Lebih dari 1.300 suku bangsa dengan keunikan tradisi, bahasa, dan kearifan lokal yang mendunia</p>
                        <a href="#suku-dominan" class="btn-explore">Mulai Jelajahi →</a>
                    </div>
                </div>
                <div class="hero-slide">
                    <img src="images/hero/Hombo Batu Nias.jpg" alt="Peta Indonesia 2">
                    <div class="hero-caption">
                        <h1>Warisan Leluhur Nusantara</h1>
                        <p>Setiap suku memiliki cerita dan warisan budaya yang patut kita lestarikan bersama</p>
                        <a href="#suku-dominan" class="btn-explore">Mulai Jelajahi →</a>
                    </div>
                </div>
                <div class="hero-slide">
                    <img src="images/hero/Javanese traditional costume.jpg" alt="Peta Indonesia 3">
                    <div class="hero-caption">
                        <h1>Bhinneka Tunggal Ika</h1>
                        <p>Berbeda-beda tetapi tetap satu jua, itulah kekuatan bangsa Indonesia</p>
                        <a href="#suku-dominan" class="btn-explore">Mulai Jelajahi →</a>
                    </div>
                </div>
                <div class="hero-slide">
                    <img src="images/hero/Lombok.jpg" alt="Peta Indonesia 4">
                    <div class="hero-caption">
                        <h1>Pesona Budaya dari Sabang sampai Merauke</h1>
                        <p>Dari tradisi, tarian, hingga kuliner, setiap suku memiliki keindahannya tersendiri</p>
                        <a href="#suku-dominan" class="btn-explore">Mulai Jelajahi →</a>
                    </div>
                </div>
            </div>
            
            <button class="slider-arrow prev" id="heroPrev">❮</button>
            <button class="slider-arrow next" id="heroNext">❯</button>
            
            <div class="slider-dots" id="heroDots">
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </div>
    </div>

    <div class="content-main-wrapper" id="main-content-wrapper">
        <!-- TOP MENU -->
        <div class="top-menu" id="home-top-menu">
            <h2>Indonesia memiliki banyak suku yang tersebar di berbagai daerahnya, dengan keunikan budaya, bahasa, dan tradisi masing-masing. Beberapa suku yang terkenal di Indonesia antara lain Suku Jawa, Sunda, Batak, Minangkabau, Bugis, Bali, Dayak, Asmat, dan Sasak. Suku Jawa dikenal dengan budaya keraton, wayang, dan batik. Suku Sunda terkenal dengan angklung serta tutur kata yang lembut. Suku Batak memiliki tradisi ulos, tortor, dan sistem marga. Suku Minangkabau menganut sistem matrilineal serta terkenal dengan nasi padang dan rumah gadang. Suku Bugis adalah pelaut ulung dengan perahu pinisi. Suku Bali kaya akan kesenian tari dan upacara keagamaan Hindu. Suku Dayak hidup di pedalaman Kalimantan dengan rumah panjang dan ukiran kayu. Suku Asmat dari Papua terkenal dengan ukiran kayu khasnya, sementara Suku Sasak di Lombok memiliki tradisi peresean dan tenun ikat.</h2>
        </div>
        
        <!-- SECTION SUKU DOMINAN -->
        <section class="suku-dominan-section" id="suku-dominan">
            <div class="content-main-wrapper">
                <h2>SUKU PALING BANYAK DI INDONESIA</h2>
                <p>Indonesia memiliki banyak suku dan Indonesia juga memiliki suku yang dominan tentunya.</p>
                
                <div class="suku-card-grid">
                    <!-- Suku Jawa -->
                    <div class="suku-card" data-suku-name="Jawa">
                        <img src="<?php 
                            if (isset($dataSuku['Jawa']['thumbnail']) && !empty($dataSuku['Jawa']['thumbnail'])) {
                                // Path dari landing_page ke root (naik 2 level: landing_page -> PJBL)
                                echo "../../" . $dataSuku['Jawa']['thumbnail'];
                            } else {
                                echo "./images/jawalandingpage.jpg";
                            }
                        ?>" alt="Suku Jawa" onerror="this.src='./images/jawalandingpage.jpg'">
                        <p>Jawa</p>
                    </div>
                    
                    <!-- Suku Sunda -->
                    <div class="suku-card" data-suku-name="Sunda">
                        <img src="<?php 
                            if (isset($dataSuku['Sunda']['thumbnail']) && !empty($dataSuku['Sunda']['thumbnail'])) {
                                echo "../../" . $dataSuku['Sunda']['thumbnail'];
                            } else {
                                echo "./images/sundalandingpage.jpg";
                            }
                        ?>" alt="Suku Sunda" onerror="this.src='./images/sundalandingpage.jpg'">
                        <p>Sunda</p>
                    </div>
                    
                    <!-- Suku Batak -->
                    <div class="suku-card" data-suku-name="Batak">
                        <img src="<?php 
                            if (isset($dataSuku['Batak']['thumbnail']) && !empty($dataSuku['Batak']['thumbnail'])) {
                                echo "../../" . $dataSuku['Batak']['thumbnail'];
                            } else {
                                echo "./images/bataklandingpage.jpg";
                            }
                        ?>" alt="Suku Batak" onerror="this.src='./images/bataklandingpage.jpg'">
                        <p>Batak</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION SUKU LAINNYA -->
        <section class="suku-lainnya-section" id="suku-lainnya-home">
            <div class="content-main-wrapper">
                <h3>SUKU-SUKU INDONESIA</h3>
                <p>Geser menu dibawah ini untuk menjelajah suku di Indonesia.</p>
                
                <div class="slider-wrapper">
                    <button class="slider-controls" id="slider-prev"><h4> ❮ </h4></button>
                    <div class="suku-lainnya-slider" id="suku-slider">
                        <?php foreach ($allSuku as $suku): ?>
                        <div class="suku-card" data-suku-name="<?php echo $suku['nama_suku']; ?>">
                            <img src="<?php 
                                if (!empty($suku['thumbnail'])) {
                                    echo "../../" . $suku['thumbnail'];
                                } else {
                                    echo "./images/default.jpg";
                                }
                            ?>" alt="Suku <?php echo $suku['nama_suku']; ?>" onerror="this.src='./images/default.jpg'">
                            <p><?php echo $suku['nama_suku']; ?></p>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    <button class="slider-controls" id="slider-next"><h4> ❯ </h4></button>
                </div>
            </div>
        </section>
    </div>

    <!-- HALAMAN DETAIL SUKU -->
    <section id="suku-detail-container" style="display: none;">
        <div class="content-main-wrapper" id="suku-detail-content-wrapper">
            <div class="suku-header-main">
                <h2 id="suku-detail-name"></h2>
            </div>

            <div class="suku-detail-content" id="suku-detail-pengertian">
                <h3>Pengertian</h3>
                <div class="suku-content-layout">
                    <div class="image-side">
                        <img id="suku-detail-image-1" src="" alt="Gambar Suku">
                    </div>
                    <div class="text-side">
                        <p id="suku-detail-deskripsi"></p>
                        
                        <ul id="suku-detail-facts"></ul>
                    </div>
                </div>
            </div>

            <div class="suku-detail-content" id="suku-detail-tradisi">
                <h3>Tradisi Khas</h3>
                <div class="suku-content-layout">
                    <div class="image-side">
                        <img id="suku-detail-image-tradisi" src="" alt="Gambar Tradisi Suku">
                    </div>
                    <div class="text-side">
                        <p id="suku-detail-tradisi-desc">Beberapa tradisi dan upacara adat yang penting dari suku ini:</p>
                        <ul id="suku-detail-tradisi-list" style="padding-left: 50px;"></ul>
                    </div>
                </div>
            </div>
            
            <div class="suku-detail-content" id="suku-detail-wilayah">
                <h3>Wilayah & Bahasa</h3>
                <div class="suku-content-layout">
                    <div class="image-side">
                        <img id="suku-detail-image-wilayah" src="./images/Group 5.png" alt="Gambar Peta Wilayah Suku">
                    </div>
                    <div class="text-side">
                        <p id="suku-detail-wilayah-desc"></p>
                        <p id="suku-detail-bahasa"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div>
            <div class="lus1">
                <img src="images/logo.png" alt="logo_tribus" style="width: 250px; height: 125px; object-fit: cover; position: relative;">
                <p style="padding-left: 40px;"><b>BANTUAN</b></p>
                <a href="../page_tentang/coab.html"><p style="padding-left: 40px; color: #fff;">Hubungi Kami</p></a>
                <a href="../page_faqs/faq.html"><p style="padding-left: 40px; color: #fff;">FAQs</p></a>
                <a href="../page_ulasan/ulasan.php"><p style="padding-left: 40px; color: #fff;">Ratting</p></a>
            </div>
            <div class="lus2">
                <p>Visi</p>
                <p>Visi kami adalah ingin semua orang dapat<br> mengetahui berbagai macam suku Di <br>Indonesia</p>
            </div>
            <p style="transform: translateY(10px);">&copy; Hak Cipta Tribus. Semua hak dilindungi.</p>
        </div>
    </footer>

    <!-- MODAL CUSTOM ALERT -->
    <div id="custom-alert-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); justify-content: center; align-items: center; z-index: 1000;">
        <div id="modal-content" style="background: white; padding: 30px; border-radius: 10px; text-align: center;">
            <p id="modal-message"></p>
            <button id="modal-close-btn" style="background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">OK</button>
        </div>
    </div>

    <!-- Panggil file PHP yang berisi JavaScript -->
    <?php include 'script.php'; ?>
</body>
</html>