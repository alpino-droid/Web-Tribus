<?php
include '../cek.php';
include '../koneksi.php';
// Menentukan halaman default
$page = isset($_GET['page']) ? $_GET['page'] : 'semua';
$keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';

// Whitelist halaman (untuk keamanan)
$allowed = ['jawa', 'batak', 'dayak', 'bugis', 'lain', 'semua', 'cari'];

// Cek apakah halaman diizinkan
if (!in_array($page, $allowed)) {
    $page = 'semua';
}

// Jika ada pencarian, set page ke cari
if(!empty($keyword)) {
    $page = 'cari';
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forum Diskusi TRIBUS</title>
    <style>
        /* Menggunakan font Istok Web */
        @import url('https://fonts.googleapis.com/css2?family=Istok+Web:wght@400;700&display=swap');

        /* Gaya umum */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Istok Web', sans-serif;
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
            flex-wrap: wrap;
            gap: 15px;
        }

        .logo {
            font-size: 18px;
            font-weight: 700;
            color: #b7a379;
            padding: 5px 10px;
        }

        .logo img {
            display: block;
        }

        .search-bar {
            flex: 1;
            max-width: 400px;
        }

        .search-bar form {
            display: flex;
            gap: 8px;
        }

        .search-bar input {
            padding: 12px 15px;
            border-radius: 20px;
            border: 1px solid #ccc;
            flex: 1;
            font-size: 14px;
            background-color: #f9f9f9;
            outline: none;
            transition: all 0.3s;
        }

        .search-bar input:focus {
            border-color: #b7a379;
            background-color: #fff;
        }

        .search-bar button {
            background-color: #b7a379;
            color: white;
            border-radius: 20px;
            padding: 0 20px;
            font-size: 14px;
        }

        .search-bar button:hover {
            background-color: #9e8a62;
        }

        .user-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-actions a {
            font-size: 14px;
            color: #555;
            transition: color 0.3s;
        }

        .user-actions a:hover {
            color: #b7a379;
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

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            flex-shrink: 0;
        }

        .new-discussion-btn {
            width: 100%;
            background-color: #b7a379;
            color: white;
            margin-bottom: 25px;
            font-size: 15px;
            padding: 12px 15px;
            box-shadow: 0 3px 6px rgba(183, 163, 121, 0.4);
            border-radius: 8px;
            text-align: center;
            display: inline-block;
            border: none;
        }

        .new-discussion-btn:hover {
            background-color: #9e8a62;
            transform: translateY(-1px);
        }

        .menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 10px 15px;
            border-radius: 8px;
            color: #555;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .menu-item:hover {
            background-color: #eeeeee;
        }

        .menu-item.active {
            background-color: #f5f0e6;
            color: #b7a379;
        }
        
        .menu-item .icon-placeholder {
            width: 12px;
            height: 12px;
            border-radius: 3px;
            margin-right: 12px;
        }
        
        .menu-item.color-red .icon-placeholder { background-color: #F44336; }
        .menu-item.color-blue .icon-placeholder { background-color: #2196F3; }
        .menu-item.color-purple .icon-placeholder { background-color: #9C27B0; }
        .menu-item.color-yellow .icon-placeholder { background-color: #FFC107; }
        
        .menu-item.active .icon-placeholder { background-color: #b7a379; }

        hr {
            border: none;
            border-top: 1px solid #eee;
            margin: 10px 0;
        }

        /* DISCUSSION LIST */
        .discussion-list-area {
            flex-grow: 1;
            min-width: 0;
        }

        .discussion-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 0 15px 0;
            margin-bottom: 10px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .sort-options button {
            background: #fff;
            color: #555;
            padding: 8px 15px;
            border: 1px solid #ccc;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 5px;
            border-radius: 20px;
        }

        .search-info {
            background-color: #e8f0fe;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
            color: #1967d2;
        }

        .search-info .clear-search {
            color: #d93025;
            margin-left: 10px;
            text-decoration: underline;
        }

        /* DISCUSSION ITEM */
        .discussion-item {
            display: flex;
            align-items: flex-start;
            padding: 15px 20px;
            background-color: #fff;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: all 0.2s;
            box-shadow: 0 1px 2px rgba(0,0,0,0.05);
        }

        .discussion-item:hover {
            background-color: #fafafa;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        
        .avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            margin-right: 15px;
            flex-shrink: 0;
            overflow: hidden;
            background-color: #b7a379;
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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

        .tag-name {
            display: inline-block;
            background: #f0f0f0;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 11px;
            margin: 5px 0;
        }

        .discussion-title {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-top: 5px;
        }

        .discussion-excerpt {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
            line-height: 1.4;
        }

        .discussion-actions {
            display: flex;
            align-items: center;
            gap: 15px;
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
            gap: 12px;
        }
        
        .stats .comment-count::before { content: '💬'; margin-right: 4px; }
        .stats .like-count::before { content: '👍'; margin-right: 4px; }

        .like-button {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        /* Dropdown menu styles */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            right: 0;
            background-color: #f9f9f9;
            min-width: 160px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 8px;
            overflow: hidden;
        }

        .dropdown-content a {
            color: black;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            transition: 0.3s;
            cursor: pointer;
        }

        .dropdown-content a:hover {
            background-color: #f1f1f1;
        }

        .dropdown-content .report-btn {
            color: red;
        }

        .dropdown-content .delete-btn {
            color: #ff4444;
        }

        .dropdown-content .edit-btn {
            color: #4CAF50;
        }

        .show {
            display: block;
        }

        /* Modal for delete confirmation */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content-delete {
            background-color: #fefefe;
            margin: 15% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 400px;
            border-radius: 10px;
            text-align: center;
        }

        .modal-buttons {
            margin-top: 20px;
        }

        .modal-buttons button {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .confirm-delete {
            background-color: #ff4444;
            color: white;
        }

        .cancel-delete {
            background-color: #cccccc;
            color: black;
        }

        /* MODAL FORM */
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
            max-width: 600px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
            position: relative;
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
        
        .form-group input[type="text"],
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
            min-height: 150px;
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
        .modal-actions button:hover {
            opacity: 0.9;
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: #fff;
            border-radius: 8px;
            color: #999;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .main-container {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
            }
            .menu {
                display: flex;
                flex-wrap: wrap;
                flex-direction: row;
                gap: 10px;
            }
            .menu-item {
                flex: 1;
                min-width: 120px;
                justify-content: center;
                text-align: center;
            }
            .new-discussion-btn {
                width: auto;
                margin-bottom: 15px;
            }
        }

        @media (max-width: 768px) {
            .header {
                padding: 15px 15px;
            }
            .search-bar {
                order: 3;
                width: 100%;
                max-width: none;
            }
            .welcome-area {
                padding: 30px 15px 15px;
            }
            .welcome-message {
                font-size: 22px;
            }
            .discussion-item {
                flex-wrap: wrap;
                padding: 12px 15px;
            }
            .discussion-actions {
                width: 100%;
                justify-content: space-between;
                margin-top: 12px;
            }
            .stats {
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .user-actions {
                width: 100%;
                justify-content: space-between;
            }
            .discussion-item {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }
            .avatar {
                margin-right: 0;
                margin-bottom: 10px;
            }
            .discussion-actions {
                justify-content: center;
                flex-wrap: wrap;
            }
            .modal-actions {
                flex-direction: column;
            }
            .modal-actions button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="logo">
            <a href="../landing_page/landing-page.php">
                <img src="logo (2).png" height="60px" width="60px" alt="Logo">
            </a>
        </div>
        <div class="search-bar">
            <form method="GET" action="forum-diskusi.php">
                <input type="text" name="q" placeholder="🔎 Cari diskusi, suku, atau penulis..." 
                       value="<?php echo htmlspecialchars($keyword); ?>">
                <button type="submit">Cari</button>
            </form>
        </div>
        <div class="user-actions">
            <a href="../page_login/Login/wilayah.php">Login</a>
            <a href="profil/profil.php">Profil</a>
        </div>
    </div>

    <!-- WELCOME AREA -->
    <div class="welcome-area">
        <h2 class="welcome-message">Selamat datang di Forum TRIBUS di Indonesia</h2>
        <p class="subtitle">Media Diskusi Online Mengenai Suku, Budaya, dan Tradisi Nusantara</p>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        
        <!-- SIDEBAR -->
        <div class="sidebar">
            <a href="post/post.php" class="new-discussion-btn">+ Mulai Diskusi</a>
            <div class="menu">
                <a href="forum-diskusi.php?page=semua" class="menu-item <?= ($page == 'semua') ? 'active' : '' ?>">
                    <span class="icon-placeholder"></span> Semua Diskusi
                </a>
                
                <hr>
                
                <a href="forum-diskusi.php?page=jawa" class="menu-item color-red <?= ($page == 'jawa') ? 'active' : '' ?>">
                    <span class="icon-placeholder"></span> Suku Jawa
                </a>
                <a href="forum-diskusi.php?page=batak" class="menu-item color-blue <?= ($page == 'batak') ? 'active' : '' ?>">
                    <span class="icon-placeholder"></span> Suku Batak
                </a>
                <a href="forum-diskusi.php?page=dayak" class="menu-item color-purple <?= ($page == 'dayak') ? 'active' : '' ?>">
                    <span class="icon-placeholder"></span> Suku Dayak
                </a>
                <a href="forum-diskusi.php?page=bugis" class="menu-item color-yellow <?= ($page == 'bugis') ? 'active' : '' ?>">
                    <span class="icon-placeholder"></span> Suku Bugis
                </a>
                <a href="forum-diskusi.php?page=lain" class="menu-item <?= ($page == 'lain') ? 'active' : '' ?>">
                    <span class="icon-placeholder" style="background-color: #607D8B;"></span> Budaya Lain
                </a>
                
                <hr>
                
                <a href="#" class="menu-item">
                    <span class="icon-placeholder" style="background-color: #5D4037;"></span> Pilihan Diskusi Lainnya
                </a>
            </div>
        </div>

        <!-- DISCUSSION LIST -->
        <div class="discussion-list-area">  
            <div class="discussion-header">
                <div class="sort-options">
                    <button>Urutkan: Terbaru ▼</button>
                </div>
            </div>

            <!-- Tampilkan info pencarian jika ada keyword -->
            <?php if(!empty($keyword)): ?>
            <div class="search-info">
                🔍 Menampilkan hasil pencarian untuk: <strong><?php echo htmlspecialchars($keyword); ?></strong>
                <a href="forum-diskusi.php?page=semua" class="clear-search">✖ Hapus pencarian</a>
            </div>
            <?php endif; ?>

            <div id="discussionContainer">
                <div class="content">
                    <?php 
                    // Jika ada keyword, gunakan file cari.php
                    if(!empty($keyword)) {
                        include "tag/cari.php";
                    } else {
                        // Pastikan file halaman exist
                        $filePath = "tag/" . $page . ".php";
                        if(file_exists($filePath)) {
                            include $filePath;
                        } else {
                            include "tag/semua.php";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal untuk konfirmasi hapus -->
    <div id="deleteModal" class="modal">
        <div class="modal-content-delete">
            <h3>Konfirmasi Hapus</h3>
            <p>Apakah Anda yakin ingin menghapus postingan:</p>
            <p><strong id="deletePostTitle"></strong>?</p>
            <p style="color: red; font-size: 14px;">Tindakan ini tidak dapat dibatalkan!</p>
            <input type="hidden" id="deletePostId">
            <div class="modal-buttons">
                <button class="confirm-delete" onclick="deletePost()">Ya, Hapus</button>
                <button class="cancel-delete" onclick="closeDeleteModal()">Batal</button>
            </div>
        </div>
    </div>

    <!-- MODAL FORM (Statis, tidak berfungsi tanpa JS) -->
    <div id="discussionModal" class="modal-overlay">
        <div class="modal-content">
            <h3>Buat Diskusi Baru</h3>
            <form id="newDiscussionForm">
                <div class="form-group">
                    <label for="discussionTitle">Judul Diskusi:</label>
                    <input type="text" id="discussionTitle" placeholder="Masukkan judul yang menarik...">
                </div>
                <div class="form-group">
                    <label for="discussionCategory">Kategori Suku:</label>
                    <select id="discussionCategory">
                        <option value="umum">Semua Diskusi (Umum)</option>
                        <option value="jawa">Suku Jawa</option>
                        <option value="batak">Suku Batak</option>
                        <option value="dayak">Suku Dayak</option>
                        <option value="bugis">Suku Bugis</option>
                        <option value="lain">Budaya Lain</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="discussionBody">Isi Diskusi:</label>
                    <textarea id="discussionBody" placeholder="Tuliskan detail dan pertanyaan Anda di sini..."></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="cancel-btn">Batal</button>
                    <button type="submit" class="submit-btn">Kirim Diskusi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
    // Dropdown toggle function
    function toggleDropdown(dropdownId) {
        var dropdown = document.getElementById(dropdownId);
        dropdown.classList.toggle("show");
    }

    // Close dropdown when clicking outside
    window.onclick = function(event) {
        if (!event.target.matches('.dropdown-btn')) {
            var dropdowns = document.getElementsByClassName("dropdown-content");
            for (var i = 0; i < dropdowns.length; i++) {
                var openDropdown = dropdowns[i];
                if (openDropdown.classList.contains('show')) {
                    openDropdown.classList.remove('show');
                }
            }
        }
        
        // Close modal if clicking outside
        var modal = document.getElementById('deleteModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }

    // Delete confirmation modal
    function showDeleteModal(postId, postTitle) {
        var modal = document.getElementById('deleteModal');
        var postIdInput = document.getElementById('deletePostId');
        
        postIdInput.value = postId;
        document.getElementById('deletePostTitle').innerText = postTitle;
        modal.style.display = "block";
    }

    function closeDeleteModal() {
        var modal = document.getElementById('deleteModal');
        modal.style.display = "none";
    }

    function deletePost() {
        var postId = document.getElementById('deletePostId').value;
        window.location.href = "postSetting/delete.php?id=" + postId;
    }

    // Edit post function
    function editPost(postId) {
        window.location.href = "postSetting/edit.php?id=" + postId;
    }

    // Report post function
    function reportPost(postId) {
        if(confirm("Apakah Anda yakin ingin melaporkan postingan ini?")) {
            window.location.href = "postSetting/lapor.php?id=" + postId;
        }
    }
    </script>
</body>
</html>