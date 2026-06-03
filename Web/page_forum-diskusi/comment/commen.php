<?php
include '../../cek.php';
include '../../koneksi.php';
if(isset($_GET['id'])) {
    $id_posting = $_GET['id'];
    $query_posting = "SELECT p.*, a.username, a.foto_profil FROM posting p JOIN akun a ON p.id_akun = a.id WHERE p.id = '$id_posting'";
    $result_posting = mysqli_query($conn, $query_posting);
    if(mysqli_num_rows($result_posting) > 0) {
        $data = mysqli_fetch_assoc($result_posting);
    } else {
        echo "<p style='text-align:center; padding:20px;'>Postingan tidak ditemukan.</p>";
        exit;
    }
} else {
    echo "<p style='text-align:center; padding:20px;'>ID posting tidak diberikan.</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Diskusi - Forum TRIBUS</title>
    <style>
        /* Menggunakan font Istok Web */
        @import url('https://fonts.googleapis.com/css2?family=Istok+Web:wght@400;700&display=swap');

        /* Gaya umum */
        body {
            font-family: 'Istok Web', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
            color: #333;
            line-height: 1.5;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        button {
            cursor: pointer;
            border: none;
            padding: 10px 15px;
            border-radius: 4px;
            font-weight: 500;
            transition: background-color 0.2s;
        }

        .icon-placeholder {
            display: inline-block;
            width: 14px;
            height: 14px;
            border-radius: 2px;
            margin-right: 10px;
            vertical-align: middle;
        }
        
        /* HEADER */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background-color: #fff;
            border-bottom: 1px solid #e0e0e0;
            box-shadow: 0 1px 2px rgba(0,0,0,0.03);
        }

        .logo {
            font-size: 18px;
            font-weight: 700;
            color: #b7a379;
            padding: 5px 10px;
        }

        .search-bar input {
            padding: 12px 15px;
            border-radius: 20px;
            border: 1px solid #ccc;
            width: 250px;
            font-size: 14px;
            background-color: #f9f9f9;
        }

        .user-actions {
            display: flex;
            align-items: center;
        }

        .user-actions a {
            margin-left: 15px;
            font-size: 14px;
            color: #555;
        }

        /* WELCOME AREA (lebih kecil untuk halaman post) */
        .welcome-area {
            background-color: #fff;
            text-align: center;
            padding: 20px 0 15px;
            border-bottom: 1px solid #e0e0e0;
        }

        .welcome-message {
            font-size: 22px;
            font-weight: 500;
            color: #444;
            margin: 0 0 5px 0;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin: 0;
        }

        /* BREADCRUMB */
        .breadcrumb {
            max-width: 1000px;
            margin: 15px auto 0;
            padding: 0 20px;
            font-size: 13px;
            color: #999;
        }
        .breadcrumb a {
            color: #b7a379;
        }
        .breadcrumb a:hover {
            text-decoration: underline;
        }

        /* MAIN CONTENT */
        .main-container {
            max-width: 1000px;
            margin: 20px auto;
            padding: 0 20px;
        }

        /* DISCUSSION POST CARD */
        .post-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .post-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .post-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .post-avatar {
            width: 55px;
            height: 55px;
            border-radius: 50%;
            background-image: url('../upload/foto_profil/<?php echo $data['foto_profil'] ?? 'image.png'; ?>');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
        }

        .author-info {
            display: flex;
            flex-direction: column;
        }

        .author-name {
            font-weight: 700;
            font-size: 16px;
            color: #b7a379;
        }

        .post-time {
            font-size: 12px;
            color: #999;
            margin-top: 3px;
        }

        .post-category {
            background-color: #f5f0e6;
            color: #b7a379;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .post-title {
            font-size: 24px;
            font-weight: 700;
            color: #333;
            margin: 15px 0 20px 0;
        }

        .post-content {
            font-size: 16px;
            line-height: 1.7;
            color: #444;
            margin-bottom: 25px;
        }

        .post-content p {
            margin-bottom: 15px;
        }

        /* GAMBAR POSTINGAN */
        .post-image {
            margin: 20px 0;
            text-align: center;
        }

        .post-image img {
            max-width: 100%;
            max-height: 400px;
            object-fit: cover;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .post-stats {
            display: flex;
            gap: 25px;
            padding-top: 15px;
            border-top: 1px solid #eee;
            font-size: 14px;
            color: #777;
        }

        .post-stats span::before {
            margin-right: 6px;
        }
        .post-stats .comments::before { content: '💬'; }
        .post-stats .likes::before { content: '👍'; }
        .post-stats .views::before { content: '👁️'; }

        /* KOMENTAR SECTION */
        .comments-section {
            background-color: #fff;
            border-radius: 8px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .comments-header {
            font-size: 18px;
            font-weight: 700;
            color: #333;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
            margin-bottom: 20px;
        }

        .comment-item {
            display: flex;
            gap: 15px;
            padding: 15px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .comment-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: #4CAF50;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 14px;
            flex-shrink: 0;
        }

        .comment-content {
            flex-grow: 1;
        }

        .comment-author {
            font-weight: 700;
            font-size: 14px;
            color: #b7a379;
        }

        .comment-time {
            font-size: 11px;
            color: #999;
            margin-left: 10px;
        }

        .comment-text {
            font-size: 14px;
            color: #555;
            margin-top: 5px;
            line-height: 1.5;
        }

        .comment-actions {
            margin-top: 8px;
        }
        .comment-actions button {
            background: none;
            padding: 0;
            font-size: 12px;
            color: #999;
            margin-right: 15px;
        }
        .comment-actions button:hover {
            color: #b7a379;
        }

        /* FORM KOMENTAR */
        .comment-form {
            background-color: #fff;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .comment-form h4 {
            font-size: 16px;
            margin: 0 0 15px 0;
            color: #333;
        }

        .comment-form textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Istok Web', sans-serif;
            font-size: 14px;
            resize: vertical;
            box-sizing: border-box;
        }

        .comment-form textarea:focus {
            outline: none;
            border-color: #b7a379;
        }

        .comment-form button {
            margin-top: 12px;
            background-color: #b7a379;
            color: white;
            padding: 10px 20px;
        }

        /* SIDEBAR KANAN (untuk informasi tambahan) */
        .two-column-layout {
            display: flex;
            gap: 30px;
        }

        .main-post-area {
            flex: 2;
        }

        .info-sidebar {
            flex: 1;
        }

        .info-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .info-card h4 {
            font-size: 16px;
            margin: 0 0 15px 0;
            padding-bottom: 10px;
            border-bottom: 1px solid #eee;
            color: #b7a379;
        }

        .info-card p {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
        }

        .tag-list {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .tag {
            background-color: #f5f0e6;
            color: #b7a379;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: none;
            color: #b7a379;
            padding: 0;
            margin-bottom: 15px;
        }
        .back-button:hover {
            text-decoration: underline;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .header {
                padding: 15px 10px;
                flex-wrap: wrap;
            }
            .search-bar {
                order: 3;
                margin-top: 10px;
                width: 100%;
            }
            .user-actions {
                margin-bottom: 10px;
            }
            .two-column-layout {
                flex-direction: column;
            }
            .post-header {
                flex-direction: column;
                gap: 12px;
            }
            .post-title {
                font-size: 20px;
            }
            .welcome-message {
                font-size: 18px;
            }
        }

        @media (max-width: 480px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .post-card, .comments-section, .comment-form {
                padding: 15px;
            }
            .post-avatar {
                width: 45px;
                height: 45px;
                font-size: 14px;
            }
            .post-title {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="logo"><a href="forum-komunitas.php"><img src="../logo (2).png" height="80px" width="80px" alt="Logo TRIBUS"></a></div>
        <div class="search-bar">
            <input type="text" placeholder="🔎 Cari Diskusi...">
        </div>
        <div class="user-actions">
            <a href="#">Tulis Baru</a>
            <a href="#">Login</a>
        </div>
    </div>

    <!-- WELCOME AREA (mini) -->
    <div class="welcome-area">
        <h2 class="welcome-message">Forum Diskusi TRIBUS</h2>
        <p class="subtitle">Media Diskusi Online Mengenai Suku, Budaya, dan Tradisi Nusantara</p>
    </div>

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="forum-komunitas.html">Beranda</a> / 
        <a href="#">Suku <?php echo $data['id_tag'] ?? 'Umum'; ?></a> / 
        <span style="color: #333;">Diskusi</span>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <div class="two-column-layout">
            <!-- AREA POSTINGAN UTAMA -->
            <div class="main-post-area">
                <!-- Tombol Kembali -->
                <button class="back-button" onclick="history.back()">← Kembali ke Forum</button>

                <!-- POST CARD -->
                <div class="post-card">
                    <div class="post-header">
                        <div class="post-author">
                            <div class="post-avatar" style="background-image: url('../upload/foto_profil/<?php echo $data['foto_profil'] ?? 'image.png'; ?>'); background-size: cover; background-position: center;"></div>
                            <div class="author-info">
                                <span class="author-name"><?php echo htmlspecialchars($data['username'] ?? 'Unknown'); ?></span>
                                <span class="post-time"><?php echo date('d M Y H:i', strtotime($data['tanggal'] ?? 'now')); ?></span>
                            </div>
                        </div>
                        <div class="post-category">🏷️ Suku <?php echo $data['id_tag'] ?? 'Umum'; ?></div>
                    </div>
                    
                    <div class="post-content">
                        <?php echo nl2br(htmlspecialchars($data['isi'] ?? '')); ?>
                    </div>
                    
                    <!-- TAMPILKAN GAMBAR POSTINGAN -->
                    <?php if(!empty($data['gambar'])): ?>
                    <div class="post-image">
                        <img src="../<?php echo $data['gambar']; ?>" alt="Gambar Postingan">
                    </div>
                    <?php endif; ?>
                    
                    <div class="post-stats">
                        <span class="comments">0 komentar</span>
                        <span class="likes">0 suka</span>
                        <span class="views">0 dilihat</span>
                    </div>
                </div>

                <!-- KOMENTAR SECTION -->
                <div class="comments-section">
                    <?php include 'isi.php'; ?>
                </div>

                <!-- FORM TAMBAH KOMENTAR -->
                <div class="comment-form">
                    <form action="proses.php" method="post">
                        <input type="hidden" name="id_posting" value="<?php echo $id_posting; ?>">
                        <textarea rows="4" placeholder="Bagikan pendapat..." name="isi"></textarea>
                        <button name="submit">Kirim Komentar</button>
                    </form>
                </div>
            </div>

            <!-- INFO SIDEBAR -->
            <div class="info-sidebar">
                <div class="info-card">
                    <h4>Tentang Diskusi</h4>
                    <p>Diskusi ini dibuat untuk membahas topik seputar suku dan budaya di Indonesia.</p>
                </div>
                <div class="info-card">
                    <h4>Tag Terkait</h4>
                    <div class="tag-list">
                        <span class="tag">Budaya</span>
                        <span class="tag">Tradisi</span>
                        <span class="tag">Adat Istiadat</span>
                        <span class="tag">Kearifan Lokal</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>