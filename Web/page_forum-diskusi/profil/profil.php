<?php
include '../../koneksi.php';
include '../../cek.php';

$id = $_SESSION['id_akun'];

// Ambil data user dari database
$queryUser = "SELECT username, foto_profil, email FROM akun WHERE id = '$id'";
$resultUser = mysqli_query($conn, $queryUser);
$userData = mysqli_fetch_assoc($resultUser);

// PERBAIKAN: Hapus kurung tutup yang tidak perlu
$queryDiskusi = "SELECT posting.*, 
                        (SELECT COUNT(*) FROM comment WHERE comment.id_posting = posting.id) as comment_count
                 FROM posting 
                 WHERE posting.id_akun = '$id' 
                 ORDER BY posting.id DESC";
$resultDiskusi = mysqli_query($conn, $queryDiskusi);

// Hitung statistik
$totalDiskusi = mysqli_num_rows($resultDiskusi);

$queryKomentar = "SELECT COUNT(*) as total FROM comment WHERE id_akun = '$id'";
$resultKomentar = mysqli_query($conn, $queryKomentar);
$totalKomentar = mysqli_fetch_assoc($resultKomentar)['total'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Forum Diskusi TRIBUS</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Istok+Web:wght@400;700&display=swap');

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
            gap: 15px;
        }

        .user-actions a {
            font-size: 14px;
            color: #555;
        }

        .user-actions .active {
            color: #b7a379;
            font-weight: 700;
        }

        /* WELCOME AREA */
        .welcome-area {
            background-color: #fff;
            text-align: center;
            padding: 40px 0 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .welcome-message {
            font-size: 26px;
            font-weight: 500;
            color: #444;
            margin: 0 0 5px 0;
        }

        .subtitle {
            color: #777;
            font-size: 16px;
            margin: 0;
        }

        /* MAIN CONTENT LAYOUT */
        .main-container {
            display: flex;
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
            gap: 30px;
        }

        /* SIDEBAR KIRI - PROFIL */
        .profile-sidebar {
            width: 280px;
            flex-shrink: 0;
        }

        .profile-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 25px;
            text-align: center;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            margin: 0 auto 15px;
            background-image: url('<?php
                if(isset($userData['foto_profil']) && !empty($userData['foto_profil'])) {
                    echo "../upload/foto_profil/" . $userData['foto_profil'];
                } else {
                    echo "../upload/foto_profil/image.png";
                }
                ?>');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: 700;
            color: white;
        }

        .profile-name {
            font-size: 22px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .profile-username {
            color: #b7a379;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .profile-bio {
            color: #666;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .profile-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 20px;
            font-weight: 700;
            color: #b7a379;
        }

        .stat-label {
            font-size: 12px;
            color: #777;
        }

        .edit-profile-btn {
            width: 100%;
            background-color: #f5f0e6;
            color: #b7a379;
            margin-top: 20px;
            padding: 10px;
            font-size: 14px;
            border-radius: 20px;
        }

        .edit-profile-btn:hover {
            background-color: #e6dac1;
        }

        /* MENU SIDEBAR */
        .profile-menu {
            background-color: #fff;
            border-radius: 8px;
            padding: 10px 0;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #555;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            border-left: 3px solid transparent;
        }

        .menu-item:hover {
            background-color: #f5f5f5;
        }

        .menu-item.active {
            background-color: #f5f0e6;
            color: #b7a379;
            border-left-color: #b7a379;
        }

        .menu-item .icon-placeholder {
            margin-right: 12px;
        }

        /* KONTEN UTAMA */
        .profile-content {
            flex-grow: 1;
        }

        .content-header {
            background-color: #fff;
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .content-header h2 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }

        /* DISKUSI ITEM */
        .discussion-item {
            display: flex;
            align-items: flex-start;
            padding: 15px 20px;
            background-color: #fff;
            border-radius: 4px;
            margin-bottom: 1px;
            transition: background-color 0.2s;
        }

        .discussion-item:hover {
            background-color: #fafafa;
        }
        
        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background-image: url('<?php
                if(isset($userData['foto_profil']) && !empty($userData['foto_profil'])) {
                    echo "../upload/foto_profil/" . $userData['foto_profil'];
                } else {
                    echo "../upload/foto_profil/image.png";
                }
                ?>');
            margin-right: 15px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 500;
            background-size: cover;
            background-position: center;
        }

        .discussion-info {
            flex-grow: 1;
        }

        .user-name {
            font-weight: 700;
            font-size: 14px;
            color: #b7a379;
            margin-bottom: 2px;
        }

        .time-ago {
            font-size: 12px;
            color: #999;
        }

        .discussion-title {
            font-size: 15px;
            font-weight: 500;
            color: #333;
            margin-top: 5px;
        }

        .discussion-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .join-discussion-btn {
            background-color: #f5f0e6;
            color: #b7a379;
            padding: 6px 15px;
            font-size: 13px;
            font-weight: 500;
            border-radius: 20px;
        }
        
        .join-discussion-btn:hover {
            background-color: #e6dac1;
        }

        .stats {
            font-size: 14px;
            color: #777;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* KOMENTAR ITEM */
        .comment-item {
            display: flex;
            align-items: flex-start;
            padding: 15px 20px;
            background-color: #fff;
            border-radius: 4px;
            margin-bottom: 1px;
        }

        .comment-content {
            flex-grow: 1;
        }

        .comment-text {
            color: #555;
            font-size: 14px;
            margin: 5px 0;
        }

        .comment-meta {
            font-size: 12px;
            color: #999;
        }

        .comment-parent {
            font-size: 12px;
            color: #b7a379;
            margin-top: 5px;
        }

        /* EMPTY STATE */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background-color: #fff;
            border-radius: 8px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }

        /* MODAL EDIT PROFIL */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }

        .modal-content {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .modal-content h3 {
            margin-top: 0;
            color: #b7a379;
            font-size: 20px;
            border-bottom: 1px solid #eee;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: 'Istok Web', sans-serif;
            font-size: 14px;
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            padding-top: 10px;
        }

        .modal-actions .cancel-btn {
            background-color: #eee;
            color: #333;
        }
        
        .modal-actions .submit-btn {
            background-color: #b7a379;
            color: white;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
            }
            .profile-sidebar {
                width: 100%;
            }
            .profile-card {
                display: flex;
                flex-wrap: wrap;
                align-items: center;
                text-align: left;
                gap: 20px;
            }
            .profile-avatar {
                margin: 0;
            }
            .profile-info {
                flex-grow: 1;
            }
            .edit-profile-btn {
                width: auto;
                margin-top: 0;
            }
            .profile-stats {
                width: 100%;
                justify-content: center;
                gap: 30px;
            }
            .profile-menu {
                display: flex;
                flex-wrap: wrap;
            }
            .menu-item {
                flex: 1;
                justify-content: center;
            }
        }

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
            .search-bar input {
                width: 100%;
            }
            .welcome-area {
                padding: 30px 15px 15px;
            }
            .welcome-message {
                font-size: 22px;
            }
            .profile-card {
                flex-direction: column;
                text-align: center;
            }
            .discussion-item {
                flex-wrap: wrap;
            }
            .discussion-actions {
                width: 100%;
                justify-content: space-between;
                margin-top: 10px;
            }
        }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="header">
        <div class="logo">
            <a href="../../landing_page/landing-page.php">
                <img src="../logo (2).png" height="60px" width="60px" alt="Logo">
            </a>
        </div>
        <div class="search-bar">
            <input type="text" placeholder="🔎 Cari Diskusi...">
        </div>
        <div class="user-actions">
            <a href="../post/post.php">Tulis Baru</a>
            <a href="profil.php" class="active">Profil Saya</a>
            <a href="../../logout.php">Logout</a>
        </div>
    </div>

    <!-- WELCOME AREA -->
    <div class="welcome-area">
        <h2 class="welcome-message">Profil Saya</h2>
        <p class="subtitle">Kelola informasi dan lihat aktivitas Anda di Forum TRIBUS</p>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        
        <!-- SIDEBAR KIRI - PROFIL -->
        <div class="profile-sidebar">
            <div class="profile-card">
                <div class="profile-avatar"></div>
                <div class="profile-info">
                    <div class="profile-name"><?php echo htmlspecialchars($userData['username'] ?? 'Pengguna'); ?></div>
                    <div class="profile-username"><?php echo htmlspecialchars($userData['email'] ?? 'email@example.com'); ?></div>
                    <div class="profile-bio"><?php echo htmlspecialchars($userData['bio'] ?? 'Pecinta budaya Nusantara | Penikmat sejarah dan tradisi'); ?></div>
                </div>
                <a href="edit.php"><button class="edit-profile-btn">✏️ Edit Profil</button></a>
                <div class="profile-stats">
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $totalDiskusi; ?></div>
                        <div class="stat-label">Diskusi</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number"><?php echo $totalKomentar; ?></div>
                        <div class="stat-label">Komentar</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number">0</div>
                        <div class="stat-label">Like Diberikan</div>
                    </div>
                </div>
            </div>

            <div class="profile-menu">
                <a href="#" class="menu-item active" data-tab="discussions">
                    <span class="icon-placeholder" style="background-color: #b7a379;"></span>
                    Diskusi Saya
                </a>
                <a href="#" class="menu-item" data-tab="comments">
                    <span class="icon-placeholder" style="background-color: #2196F3;"></span>
                    Komentar Saya
                </a>
                <a href="#" class="menu-item" data-tab="saved">
                    <span class="icon-placeholder" style="background-color: #4CAF50;"></span>
                    Diskusi Tersimpan
                </a>
                <a href="#" class="menu-item" data-tab="settings">
                    <span class="icon-placeholder" style="background-color: #FF9800;"></span>
                    Pengaturan
                </a>
            </div>
        </div>

        <!-- KONTEN UTAMA -->
        <div class="profile-content">
            <div class="content-header">
                <h2 id="contentTitle">Diskusi Saya</h2>
            </div>

            <!-- TAB DISKUSI -->
            <div id="discussionsTab" class="tab-content">
                <div id="discussionContainer">
                    <?php if (mysqli_num_rows($resultDiskusi) > 0): ?>
                        <?php while($diskusi = mysqli_fetch_assoc($resultDiskusi)): ?>
                        <div class="discussion-item">
                            <div class="avatar">
                                
                            </div>
                            <div class="discussion-info">
                                <div class="user-name"><?php echo htmlspecialchars($userData['username']); ?></div>
                                <div class="time-ago"><?php echo date('d M Y H:i', strtotime($diskusi['tanggal'])); ?></div>
                                <div class="discussion-title">
                                    <?php echo htmlspecialchars(substr($diskusi['isi'], 0, 100)) . (strlen($diskusi['isi']) > 100 ? '...' : ''); ?>
                                </div>
                            </div>
                            <div class="discussion-actions">
                                <a href="../comment/commen.php?id=<?php echo $diskusi['id']; ?>">
                                    <button class="join-discussion-btn">Lihat Diskusi</button>
                                </a>
                                <div class="stats">
                                    <span class="comment-count">💬 <?php echo $diskusi['comment_count']; ?></span>
                                    <span class="like-count">👍 <?php echo $diskusi['like_count'] ?? 0; ?></span>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="empty-state">
                            <div class="empty-state-icon">📝</div>
                            <p>Belum ada diskusi yang Anda buat</p>
                            <small>Mulai diskusi baru dengan klik tombol "Tulis Baru"</small>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- TAB KOMENTAR -->
            <div id="commentsTab" class="tab-content" style="display: none;">
                <?php
                // Ambil komentar user
                $queryKomentarList = "SELECT comment.*, posting.isi as posting_isi, posting.id as posting_id 
                                      FROM comment 
                                      JOIN posting ON comment.id_posting = posting.id 
                                      WHERE comment.id_akun = '$id' 
                                      ORDER BY comment.id DESC";
                $resultKomentarList = mysqli_query($conn, $queryKomentarList);
                ?>
                <?php if (mysqli_num_rows($resultKomentarList) > 0): ?>
                    <?php while($komentar = mysqli_fetch_assoc($resultKomentarList)): ?>
                    <div class="comment-item">
                        <div class="avatar">
                            
                        </div>
                        <div class="comment-content">
                            <div class="user-name"><?php echo htmlspecialchars($userData['username']); ?></div>
                            <div class="comment-meta"><?php echo date('d M Y H:i', strtotime($komentar['created_at'] ?? $komentar['tanggal'] ?? date('Y-m-d H:i:s'))); ?></div>
                            <div class="comment-text"><?php echo htmlspecialchars(substr($komentar['isi_comment'], 0, 150)); ?></div>
                            <div class="comment-parent">
                                Membalas diskusi: "<?php echo htmlspecialchars(substr($komentar['posting_isi'], 0, 50)); ?>"
                            </div>
                        </div>
                    </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <div class="empty-state-icon">💬</div>
                        <p>Belum ada komentar yang Anda tulis</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TAB TERSIMPAN -->
            <div id="savedTab" class="tab-content" style="display: none;">
                <div class="empty-state">
                    <div class="empty-state-icon">⭐</div>
                    <p>Belum ada diskusi yang disimpan</p>
                    <small>Klik ikon bintang pada diskusi untuk menyimpannya</small>
                </div>
            </div>

            <!-- TAB PENGATURAN -->
            <div id="settingsTab" class="tab-content" style="display: none;">
                <div style="background-color: #fff; padding: 20px; border-radius: 8px;">
                    <h3 style="margin-top: 0; color: #b7a379;">Pengaturan Akun</h3>
                    <form id="settingsForm" method="POST" action="update_settings.php">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label>Password Baru</label>
                            <input type="password" name="new_password" placeholder="Kosongkan jika tidak ingin mengubah">
                        </div>
                        <div class="form-group">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="confirm_password" placeholder="Ketik ulang password baru">
                        </div>
                        <div class="form-group">
                            <label>Bio</label>
                            <textarea name="bio" rows="3"><?php echo htmlspecialchars($userData['bio'] ?? ''); ?></textarea>
                        </div>
                        <div class="modal-actions">
                            <button type="submit" class="submit-btn">Simpan Perubahan</button>
                        </div>
                    </form>
                    
                    <hr style="margin: 30px 0;">
                    
                    <h3 style="color: #f44336;">Hapus Akun</h3>
                    <p style="color: #777; font-size: 14px;">Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus permanen.</p>
                    <button style="background-color: #f44336; color: white;" onclick="confirmDelete()">Hapus Akun Saya</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Tab switching
        const tabs = document.querySelectorAll('.menu-item');
        const tabContents = {
            discussions: document.getElementById('discussionsTab'),
            comments: document.getElementById('commentsTab'),
            saved: document.getElementById('savedTab'),
            settings: document.getElementById('settingsTab')
        };
        const contentTitle = document.getElementById('contentTitle');

        tabs.forEach(tab => {
            tab.addEventListener('click', function(e) {
                e.preventDefault();
                const tabId = this.getAttribute('data-tab');
                
                tabs.forEach(t => t.classList.remove('active'));
                this.classList.add('active');
                
                Object.values(tabContents).forEach(content => {
                    if (content) content.style.display = 'none';
                });
                
                if (tabContents[tabId]) {
                    tabContents[tabId].style.display = 'block';
                }
                
                const titles = {
                    discussions: 'Diskusi Saya',
                    comments: 'Komentar Saya',
                    saved: 'Diskusi Tersimpan',
                    settings: 'Pengaturan Akun'
                };
                contentTitle.textContent = titles[tabId] || 'Aktivitas Saya';
            });
        });

        // Hapus akun confirmation
        function confirmDelete() {
            if (confirm('Apakah Anda yakin ingin menghapus akun? Tindakan ini TIDAK DAPAT DIBATALKAN!')) {
                const secondConfirm = confirm('KONFIRMASI TERAKHIR: Semua data Anda akan hilang. Yakin?');
                if (secondConfirm) {
                    window.location.href = 'delete_account.php';
                }
            }
        }

        // Settings form
        document.getElementById('settingsForm')?.addEventListener('submit', function(e) {
            const newPass = this.querySelector('[name="new_password"]').value;
            const confirmPass = this.querySelector('[name="confirm_password"]').value;
            if (newPass !== confirmPass) {
                e.preventDefault();
                alert('Password baru dan konfirmasi password tidak cocok!');
            }
        });
    </script>
</body>
</html>