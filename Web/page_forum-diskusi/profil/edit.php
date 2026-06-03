<?php
include '../../koneksi.php';
include '../../cek.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Forum Diskusi TRIBUS</title>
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
            transition: all 0.2s;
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

        /* MAIN CONTAINER */
        .main-container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }

        /* EDIT CARD */
        .edit-card {
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        .edit-header {
            padding: 25px 30px;
            border-bottom: 1px solid #eee;
            background: linear-gradient(135deg, #faf8f5 0%, #fff 100%);
        }

        .edit-header h1 {
            margin: 0;
            font-size: 24px;
            color: #b7a379;
            font-weight: 600;
        }

        .edit-header p {
            margin: 8px 0 0;
            color: #777;
            font-size: 14px;
        }

        .edit-body {
            padding: 30px;
        }

        /* FORM STYLES */
        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #444;
            font-size: 14px;
        }

        .form-group label .required {
            color: #f44336;
            margin-left: 3px;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-family: 'Istok Web', sans-serif;
            font-size: 14px;
            transition: all 0.2s;
            box-sizing: border-box;
            background-color: #fefefe;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #b7a379;
            box-shadow: 0 0 0 3px rgba(183, 163, 121, 0.1);
        }

        .form-group textarea {
            min-height: 100px;
            resize: vertical;
        }

        .form-group .hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }

        .error-message {
            font-size: 12px;
            color: #f44336;
            margin-top: 5px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .form-group.error input,
        .form-group.error textarea,
        .form-group.error select {
            border-color: #f44336;
            background-color: #ffebee;
        }

        /* UPLOAD PHOTO */
        .photo-upload {
            display: flex;
            align-items: flex-start;
            gap: 25px;
            flex-wrap: wrap;
        }

        .photo-preview {
            text-align: center;
        }

        .current-photo {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            background-color: #f0f0f0;
            border: 3px solid #b7a379;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .photo-preview p {
            margin: 8px 0 0;
            font-size: 12px;
            color: #777;
        }

        .upload-area {
            flex: 1;
        }

        .upload-btn {
            background-color: #f5f0e6;
            color: #b7a379;
            padding: 10px 20px;
            border-radius: 6px;
            display: inline-block;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            border: 1px solid #e0d5c0;
        }

        .upload-btn:hover {
            background-color: #e6dac1;
        }

        #fileInput {
            display: none;
        }

        .file-name {
            font-size: 12px;
            color: #666;
            margin-top: 8px;
        }

        /* ROW 2 KOLOM */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        /* BUTTONS */
        .form-actions {
            display: flex;
            gap: 15px;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #eee;
        }

        .btn-cancel {
            background-color: #f0f0f0;
            color: #666;
            padding: 12px 25px;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn-cancel:hover {
            background-color: #e0e0e0;
        }

        .btn-save {
            background-color: #b7a379;
            color: white;
            padding: 12px 30px;
            border-radius: 8px;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(183, 163, 121, 0.3);
        }

        .btn-save:hover {
            background-color: #a08f68;
            transform: translateY(-1px);
        }

        .btn-save:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        /* ALERT */
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: none;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert.success {
            background-color: #e8f5e9;
            color: #2e7d32;
            border-left: 4px solid #4caf50;
            display: block;
        }

        .alert.error {
            background-color: #ffebee;
            color: #c62828;
            border-left: 4px solid #f44336;
            display: block;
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
            .edit-body {
                padding: 20px;
            }
            .form-row {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            .photo-upload {
                flex-direction: column;
                align-items: center;
            }
            .form-actions {
                flex-direction: column;
            }
            .form-actions button {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <!-- HEADER -->
    <div class="header">
        <div class="logo"><a href="../../landing_page/landing-page.php"><img src="../logo (2).png" height="80px" width="80px" alt="Logo"></a></div>
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔎 Cari Diskusi...">
        </div>
        <div class="user-actions">
            <a href="../page_forum-diskusi/post/post.php">Tulis Baru</a>
            <a href="profil.php" class="active">Profil Saya</a>
            <a href="#" id="logoutBtn">Logout</a>
        </div>
    </div>

    <!-- MAIN CONTENT -->
     <?php
        $id = $_SESSION['id_akun'];
        $query = "SELECT username, foto_profil FROM akun WHERE id = '$id'";
        $result = mysqli_query($conn, $query);
        $data = mysqli_fetch_assoc($result);          
     ?>
    <div class="main-container">
        <div class="edit-card">
            <div class="edit-header">
                <h1>✏️ Edit Profil</h1>
                <p>Perbarui informasi akun Anda</p>
            </div>
            
            <div class="edit-body">
                <!-- Alert Message -->
                <div id="alertMessage" class="alert"></div>

                <form id="editProfileForm" enctype="multipart/form-data" method="POST" action="proses_edit.php">
                    <!-- Foto Profil -->
                    <div class="form-group" id="photoGroup">
                        <label>Foto Profil</label>
                        <div class="photo-upload">
                            <div class="photo-preview">
                                <img id="photoPreview" class="current-photo" 
                                src="<?php if(isset($data['foto_profil']) && !empty($data['foto_profil'])) {
                                                echo "../upload/foto_profil/" . $data['foto_profil'];
                                            } else {
                                                echo "../upload/foto_profil/image.png";
                                            }
                                    ?>" alt="Foto Profil">
                                <p>Foto saat ini</p>
                            </div>
                            <div class="upload-area">
                                <label class="upload-btn" for="fileInput">
                                    📁 Pilih Foto Baru
                                </label>
                                <input type="file" id="fileInput" name="foto_profil" accept="image/jpeg, image/png, image/jpg">
                                <div class="file-name" id="fileName"></div>
                                <div class="hint">Format: JPG, PNG. Maksimal 2MB</div>
                            </div>
                        </div>
                        <div class="error-message" id="photoError"></div>
                    </div>

                    <!-- Nama Lengkap -->
                    <div class="form-group" id="nameGroup">
                        <label>Nama Lengkap <span class="required">*</span></label>
                        <input type="text" id="fullName" value="<?php echo $data['username']; ?>" placeholder="Masukkan nama lengkap" name="username">
                        <div class="error-message" id="nameError"></div>
                    </div>

                    <!-- Row 2 kolom -->
                    <div class="form-row">
                        <div class="form-group" id="emailGroup">
                            <label>Email <span class="required">*</span></label>
                            <input type="email" id="email" value="<?php echo $_SESSION['email']; ?>" placeholder="Email aktif" name="email">
                            <div class="error-message" id="emailError"></div>
                        </div>
                    </div>

                    

                    <!-- Tombol Aksi -->
                    <div class="form-actions">
                        <a href="profil.php">
                            <button type="button" class="btn-cancel">Batal</button>
                        </a>
                        <button type="submit" class="btn-save" id="saveBtn" name="submit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements
        const form = document.getElementById('editProfileForm');
        const fileInput = document.getElementById('fileInput');
        const photoPreview = document.getElementById('photoPreview');
        const fileName = document.getElementById('fileName');
        const saveBtn = document.getElementById('saveBtn');
        const alertMessage = document.getElementById('alertMessage');

        // Data profil awal (simulasi)
        let profileData = {
            fullName: 'Sandi Wibowo',
            username: '@sandiwibowo',
            email: 'sandi.wibowo@example.com',
            bio: 'Pecinta budaya Nusantara | Penikmat sejarah dan tradisi',
            location: 'Yogyakarta, Indonesia',
            website: 'https://instagram.com/sandiwibowo',
            gender: 'Laki-laki',
            birthdate: '1995-05-15'
        };

        // Fungsi show alert
        function showAlert(message, type) {
            alertMessage.textContent = message;
            alertMessage.className = `alert ${type}`;
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                alertMessage.style.display = 'none';
                alertMessage.className = 'alert';
            }, 3000);
        }

        // Clear all error styles
        function clearErrors() {
            const errorGroups = ['nameGroup', 'usernameGroup', 'emailGroup', 'bioGroup', 'photoGroup'];
            errorGroups.forEach(group => {
                const element = document.getElementById(group);
                if (element) {
                    element.classList.remove('error');
                    const errorMsg = element.querySelector('.error-message');
                    if (errorMsg) errorMsg.classList.remove('show');
                }
            });
        }

        // Show error on specific field
        function showError(fieldId, message) {
            const group = document.getElementById(fieldId);
            if (group) {
                group.classList.add('error');
                const errorMsg = group.querySelector('.error-message');
                if (errorMsg) {
                    errorMsg.textContent = message;
                    errorMsg.classList.add('show');
                }
            }
        }

        // Validasi form
        function validateForm() {
            let isValid = true;
            clearErrors();
            
            // Validasi Nama
            const fullName = document.getElementById('fullName').value.trim();
            if (!fullName) {
                showError('nameGroup', 'Nama lengkap wajib diisi!');
                isValid = false;
            } else if (fullName.length < 3) {
                showError('nameGroup', 'Nama lengkap minimal 3 karakter!');
                isValid = false;
            }
            
            // Validasi Username
            let username = document.getElementById('username').value.trim();
            if (!username) {
                showError('usernameGroup', 'Username wajib diisi!');
                isValid = false;
            } else if (username.length < 3) {
                showError('usernameGroup', 'Username minimal 3 karakter!');
                isValid = false;
            } else if (username.includes(' ')) {
                showError('usernameGroup', 'Username tidak boleh mengandung spasi!');
                isValid = false;
            }
            
            // Validasi Email
            const email = document.getElementById('email').value.trim();
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!email) {
                showError('emailGroup', 'Email wajib diisi!');
                isValid = false;
            } else if (!emailRegex.test(email)) {
                showError('emailGroup', 'Format email tidak valid!');
                isValid = false;
            }
            
            // Validasi Bio (max 160 char)
            const bio = document.getElementById('bio').value;
            if (bio.length > 160) {
                showError('bioGroup', 'Bio maksimal 160 karakter! (Sekarang: ' + bio.length + ' karakter)');
                isValid = false;
            }
            
            return isValid;
        }

        // Validasi file foto
        function validatePhoto(file) {
            const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg'];
            if (!allowedTypes.includes(file.type)) {
                showError('photoGroup', 'Format file tidak didukung. Gunakan JPG atau PNG.');
                return false;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                showError('photoGroup', 'Ukuran file terlalu besar. Maksimal 2MB.');
                return false;
            }
            
            return true;
        }

        // Preview foto
        function previewPhoto(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                photoPreview.src = e.target.result;
            };
            reader.readAsDataURL(file);
            fileName.textContent = `📎 ${file.name}`;
        }

        // Handle file upload
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Clear previous photo error
                const photoGroup = document.getElementById('photoGroup');
                photoGroup.classList.remove('error');
                const photoError = document.getElementById('photoError');
                if (photoError) photoError.classList.remove('show');
                
                if (validatePhoto(file)) {
                    previewPhoto(file);
                } else {
                    fileInput.value = '';
                    fileName.textContent = '';
                }
            }
        });

        // Real-time username validation (no spaces)
        const usernameInput = document.getElementById('username');
        usernameInput.addEventListener('input', function(e) {
            if (this.value.includes(' ')) {
                this.value = this.value.replace(/\s/g, '');
                showError('usernameGroup', 'Username tidak boleh mengandung spasi!');
            } else {
                const group = document.getElementById('usernameGroup');
                group.classList.remove('error');
                const errorMsg = group.querySelector('.error-message');
                if (errorMsg) errorMsg.classList.remove('show');
            }
        });

        // Real-time bio character counter
        const bioInput = document.getElementById('bio');
        const bioHint = document.querySelector('#bioGroup .hint');
        bioInput.addEventListener('input', function() {
            const length = this.value.length;
            bioHint.textContent = `Maksimal 160 karakter (${length}/160)`;
            if (length > 160) {
                bioHint.style.color = '#f44336';
            } else {
                bioHint.style.color = '#999';
            }
        });

        // Collect form data
        function collectFormData() {
            return {
                fullName: document.getElementById('fullName').value.trim(),
                username: document.getElementById('username').value.trim(),
                email: document.getElementById('email').value.trim(),
                bio: document.getElementById('bio').value,
                location: document.getElementById('location').value,
                website: document.getElementById('website').value,
                gender: document.getElementById('gender').value,
                birthdate: document.getElementById('birthdate').value,
                hasNewPhoto: fileInput.files.length > 0
            };
        }

        // Simulate save to backend
        function saveToBackend(formData) {
            return new Promise((resolve) => {
                // Simulasi delay API
                setTimeout(() => {
                    console.log('Data yang disimpan:', formData);
                    console.log('Foto baru:', fileInput.files[0] || 'Tidak ada foto baru');
                    
                    // Update profileData
                    profileData = { ...formData };
                    
                    resolve({ success: true, message: 'Profil berhasil diperbarui!' });
                }, 1000);
            });
        }

        // Handle form submit
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            if (!validateForm()) {
                showAlert('Mohon periksa kembali form yang Anda isi!', 'error');
                return;
            }
            
            // Disable save button and show loading
            saveBtn.disabled = true;
            saveBtn.textContent = 'Menyimpan...';
            
            const formData = collectFormData();
            
            try {
                const result = await saveToBackend(formData);
                
                if (result.success) {
                    showAlert(result.message, 'success');
                    
                    // Simpan data ke sessionStorage untuk ditampilkan di halaman profil
                    sessionStorage.setItem('profileUpdated', 'true');
                    sessionStorage.setItem('updatedProfileData', JSON.stringify(formData));
                    
                    // Redirect after 1.5 seconds
                    setTimeout(() => {
                        window.location.href = 'profil.php';
                    }, 1500);
                } else {
                    showAlert(result.message, 'error');
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Simpan Perubahan';
                }
            } catch (error) {
                showAlert('Terjadi kesalahan. Silakan coba lagi!', 'error');
                saveBtn.disabled = false;
                saveBtn.textContent = 'Simpan Perubahan';
            }
        });

        // Logout handler
        document.getElementById('logoutBtn').addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Apakah Anda yakin ingin logout?')) {
                sessionStorage.clear();
                window.location.href = '../index.php';
            }
        });

        // Search handler
        const searchInput = document.getElementById('searchInput');
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                const query = this.value.trim();
                if (query) {
                    alert('Mencari: ' + query + '\n(Fitur pencarian akan segera hadir)');
                }
            }
        });

        // Initialize bio counter
        bioInput.dispatchEvent(new Event('input'));

        console.log('Edit profil page ready - Frontend only');
    </script>
</body>
</html>