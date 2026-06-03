<?
include '../cek.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mulai Diskusi Baru - Forum TRIBUS</title>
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

        /* WELCOME AREA */
        .welcome-area {
            background-color: #fff;
            text-align: center;
            padding: 30px 0 20px;
            border-bottom: 1px solid #e0e0e0;
        }

        .welcome-message {
            font-size: 24px;
            font-weight: 500;
            color: #444;
            margin: 0 0 5px 0;
        }

        .subtitle {
            color: #777;
            font-size: 14px;
            margin: 0;
        }

        /* MAIN CONTENT */
        .main-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* FORM CARD */
        .form-card {
            background-color: #fff;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .form-card h2 {
            font-size: 22px;
            color: #b7a379;
            margin: 0 0 5px 0;
        }

        .form-card .subtitle-form {
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #555;
        }

        .form-group label .required {
            color: #e74c3c;
        }

        .form-group input[type="text"],
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-family: 'Istok Web', sans-serif;
            font-size: 14px;
            box-sizing: border-box;
            transition: border-color 0.2s;
        }

        .form-group input[type="text"]:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #b7a379;
        }

        .form-group textarea {
            resize: vertical;
            min-height: 180px;
        }

        /* Gaya untuk fitur unggah foto */
        .photo-upload-wrapper {
            margin-top: 5px;
        }
        .file-input-label {
            display: inline-block;
            background-color: #f5f0e6;
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px 16px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            color: #b7a379;
            transition: all 0.2s;
        }
        .file-input-label:hover {
            background-color: #ede4d6;
            border-color: #b7a379;
        }
        .file-input-hidden {
            display: none;
        }
        .photo-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 15px;
        }
        .preview-item {
            position: relative;
            width: 100px;
            height: 100px;
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #e0e0e0;
            background-color: #f9f9f9;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .preview-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .remove-photo {
            position: absolute;
            top: 4px;
            right: 4px;
            background: rgba(0,0,0,0.6);
            color: white;
            border: none;
            border-radius: 50%;
            width: 22px;
            height: 22px;
            font-size: 14px;
            line-height: 1;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background 0.2s;
        }
        .remove-photo:hover {
            background-color: #e74c3c;
        }
        .photo-info {
            font-size: 12px;
            color: #888;
            margin-top: 8px;
        }

        .form-row {
            display: flex;
            gap: 20px;
        }

        .form-row .form-group {
            flex: 1;
        }

        /* Radio Group untuk jenis kelamin */
        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
            cursor: pointer;
            margin-bottom: 0;
        }
        .radio-group input[type="radio"] {
            width: auto;
            cursor: pointer;
        }

        /* Preview Tag */
        .tag-preview {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 10px;
        }
        .tag {
            background-color: #f5f0e6;
            color: #b7a379;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
        }

        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .form-actions .cancel-btn {
            background-color: #eee;
            color: #333;
        }

        .form-actions .submit-btn {
            background-color: #b7a379;
            color: white;
            padding: 12px 25px;
        }

        .form-actions button:hover {
            opacity: 0.9;
        }

        /* Info Box */
        .info-box {
            background-color: #f5f0e6;
            border-radius: 8px;
            padding: 15px 20px;
            margin-bottom: 20px;
            font-size: 13px;
            color: #666;
        }
        .info-box strong {
            color: #b7a379;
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
            .form-row {
                flex-direction: column;
                gap: 0;
            }
            .form-card {
                padding: 20px;
            }
            .form-actions {
                flex-direction: column;
            }
            .form-actions button {
                width: 100%;
            }
            .preview-item {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="logo"><a href="forum-komunitas.html"><img src="../logo (2).png" height="80px" width="80px" alt="Logo TRIBUS"></a></div>
        <div class="search-bar">
            <input type="text" placeholder="🔎 Cari Diskusi...">
        </div>
        <div class="user-actions">
            <a href="mulai-diskusi.html" style="color: #b7a379; font-weight: 500;">Tulis Baru</a>
            <a href="#">Login</a>
        </div>
    </div>

    <!-- WELCOME AREA (mini) -->
    <div class="welcome-area">
        <h2 class="welcome-message">Mulai Diskusi Baru</h2>
        <p class="subtitle">Bagikan pengetahuan atau pertanyaan Anda tentang suku, budaya, dan tradisi Nusantara</p>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-container">
        <!-- Info Box -->
        <div class="info-box">
            💡 <strong>Tips membuat diskusi yang baik:</strong> Gunakan judul yang jelas dan deskriptif, jelaskan konteks dengan lengkap, serta sertakan pertanyaan spesifik agar diskusi lebih terarah.
        </div>

        <!-- FORM CARD -->
        <div class="form-card">
            <h2>✏️ Buat Diskusi Baru</h2>
            <div class="subtitle-form">Isi formulir di bawah ini untuk memulai diskusi</div>

            <!-- Tambahkan enctype="multipart/form-data" untuk mendukung upload file -->
            <form action="proses.php" method="POST" enctype="multipart/form-data">
                <div class="form-row">
                    <div class="form-group">
                        <label for="category">Kategori Suku <span class="required">*</span></label>
                        <select id="category" name="kategori" required>
                            <option value="">Pilih Kategori</option>
                            <option value="jawa">Suku Jawa</option>
                            <option value="batak">Suku Batak</option>
                            <option value="dayak">Suku Dayak</option>
                            <option value="bugis">Suku Bugis</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="content">Isi Diskusi <span class="required">*</span></label>
                    <textarea id="content" name="isi" placeholder="Tuliskan detail, pertanyaan, atau informasi yang ingin Anda bagikan... 

Contoh:
- Apa yang ingin Anda diskusikan?
- Latar belakang topik ini
- Pertanyaan spesifik untuk peserta diskusi" required></textarea>
                </div>

                <!-- ========== FITUR UNGGAH FOTO (TAMBAHAN) ========== -->
                <div class="form-group">
                    <label>📸 Lampirkan Foto (Opsional)</label>
                    <div class="photo-upload-wrapper">
                        <label for="photoInput" class="file-input-label">
                            📁 Pilih Foto (JPG, PNG, GIF)
                        </label>
                        <input type="file" id="photoInput" name="gambar" accept="image/jpeg,image/png,image/gif" class="file-input-hidden">
                        <div class="photo-info">* Mendukung format JPG, PNG, GIF. Maksimal 5MB.</div>
                        
                        <!-- Container untuk preview foto -->
                        <div id="photoPreview" class="photo-preview-container"></div>
                    </div>
                </div>
                <!-- ========== AKHIR FITUR UNGGAH FOTO ========== -->

                <div class="form-actions">
                    <button type="button" class="cancel-btn" onclick="history.back()">Batal</button>
                    <button type="submit" class="submit-btn" name="submit">🚀 Kirim Diskusi</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fitur preview foto sederhana tanpa mengubah struktur lain
        const photoInput = document.getElementById('photoInput');
        const previewContainer = document.getElementById('photoPreview');

        // Event ketika user memilih file
        photoInput.addEventListener('change', function(event) {
            // Bersihkan preview sebelumnya
            previewContainer.innerHTML = '';
            
            const file = event.target.files[0];
            if (!file) return;
            
            // Validasi tipe file
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];
            if (!allowedTypes.includes(file.type)) {
                alert('Format file tidak didukung. Silakan pilih file JPG, PNG, atau GIF.');
                photoInput.value = ''; // reset input
                return;
            }
            
            // Validasi ukuran file (maks 5MB = 5 * 1024 * 1024 bytes)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file terlalu besar. Maksimal 5MB.');
                photoInput.value = ''; // reset input
                return;
            }
            
            // Buat preview gambar
            const reader = new FileReader();
            reader.onload = function(e) {
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Preview Foto';
                
                const removeBtn = document.createElement('button');
                removeBtn.innerHTML = '✕';
                removeBtn.className = 'remove-photo';
                removeBtn.title = 'Hapus foto';
                removeBtn.onclick = function() {
                    // Hapus preview dan reset input file
                    previewContainer.innerHTML = '';
                    photoInput.value = '';
                };
                
                previewItem.appendChild(img);
                previewItem.appendChild(removeBtn);
                previewContainer.appendChild(previewItem);
            };
            reader.readAsDataURL(file);
        });
        
        // Catatan: Form akan tetap submit ke proses.php dengan membawa file foto (name="discussion_photo")
        // Sisi server dapat mengakses file melalui $_FILES['discussion_photo'] (PHP)
        // Fitur ini murni menambahkan upload foto tanpa mengubah elemen lain.
    </script>
</body>
</html>