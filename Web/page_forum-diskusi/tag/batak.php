<?php
// Query dengan 3 tabel: akun, posting, dan tags
$query = "SELECT posting.*, akun.username, akun.foto_profil, tags.name
          FROM posting 
          JOIN akun ON posting.id_akun = akun.id 
          JOIN tags ON posting.id_tag = tags.id 
          WHERE tags.name = 'batak' 
          ORDER BY posting.id DESC";

$result = mysqli_query($conn, $query);

if(!$result) {
    die("Error: " . mysqli_error($conn));
}

// Cek apakah ada data
if(mysqli_num_rows($result) > 0) {
    while($data = mysqli_fetch_assoc($result)) {

        // Query hitung komentar - pakai $data['id'] dari hasil loop
        $query2 = "SELECT COUNT(*) AS comment_count FROM comment WHERE id_posting = " . $data['id'];
        $result2 = mysqli_query($conn, $query2);
        $data2 = mysqli_fetch_assoc($result2);

        $queryLike = "SELECT COUNT(*) FROM posting WHERE suka = " . $data['id'];
        $resultLike = mysqli_query($conn, $queryLike);
        $dataLike = mysqli_fetch_assoc($resultLike);

        // Tentukan URL foto profil
        $fotoProfil = !empty($data['foto_profil']) 
            ? "./upload/foto_profil/" . $data['foto_profil'] 
            : "./upload/foto_profil/image.png";
        
        // Path gambar postingan
        $gambarPosting = !empty($data['gambar']) 
            ? "./" . $data['gambar'] 
            : "";
?>

<div class="discussion-item">
    <!-- AVATAR -->
    <div class="avatar">
        <img src="<?php echo $fotoProfil; ?>" 
             style="width: 100%; height: 100%; object-fit: cover; border-radius: 50%;"
             alt="Foto Profil">
    </div>
    
    <div class="discussion-info">
        <div class="user-name"><?php echo htmlspecialchars($data['username'] ?? 'Unknown'); ?></div>
        <div class="time-ago"><?php echo date('d M Y H:i', strtotime($data['created_at'] ?? 'now')); ?></div>
        
        <div class="discussion-title">
            <?php echo htmlspecialchars($data['judul'] ?? substr($data['isi'] ?? '', 0, 100)); ?>
        </div>
        
        <!-- TAMPILKAN GAMBAR POSTINGAN -->
        <?php if(!empty($gambarPosting)): ?>
        <div class="posting-image" style="margin-top: 10px;">
            <img src="<?php echo $gambarPosting; ?>" 
                 alt="Gambar Postingan" 
                 style="max-width: 100%; max-height: 250px; object-fit: cover; border-radius: 8px;">
        </div>
        <?php endif; ?>
    </div>
    
    <div class="discussion-actions">
        <a href="../page_forum-diskusi/comment/commen.php?id=<?php echo $data['id']; ?>">
            <button class="join-discussion-btn">Masuk Diskusi</button>
        </a>
        <div class="stats">
            <span class="comment-count"><?php echo $data2['comment_count'] ?? 0; ?></span>

            <a href="../page_forum-diskusi/like.php?id_target=<?php echo $data['id']; ?>" class="like-button">
                <span class="like-count"><?php echo $dataLike['suka'] ?? '0'; ?></span>
            </a>
            
            <!-- Dropdown menu untuk ⋮ -->
            <div class="dropdown">
                <a class="dropdown-btn" onclick="toggleDropdown('dropdown-<?php echo $data['id']; ?>')" style="cursor: pointer;">
                    ⋮
                </a>
                <div id="dropdown-<?php echo $data['id']; ?>" class="dropdown-content">
                    <a class="edit-btn" onclick="editPost(<?php echo $data['id']; ?>)">✏️ Edit</a>
                    <a class="delete-btn" onclick="showDeleteModal(<?php echo $data['id']; ?>, '<?php echo addslashes(htmlspecialchars($data['judul'] ?? substr($data['isi'] ?? '', 0, 50))); ?>')">🗑️ Hapus</a>
                    <a class="report-btn" onclick="reportPost(<?php echo $data['id']; ?>)">⚠️ Laporkan</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php 
    }
} else {
    echo "<p style='text-align:center; padding:20px;'>Belum ada diskusi untuk suku Batak.</p>";
}
?>

<!-- Modal untuk konfirmasi hapus -->
<div id="deleteModal" class="modal">
    <div class="modal-content">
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

<style>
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

.modal-content {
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
</style>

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
    window.location.href = "../page_forum-diskusi/postSetting/delete.php?id=" + postId;
}

// Edit post function
function editPost(postId) {
    window.location.href = "../page_forum-diskusi/postSetting/edit.php?id=" + postId;
}

// Report post function
function reportPost(postId) {
    if(confirm("Apakah Anda yakin ingin melaporkan postingan ini?")) {
        window.location.href = "../page_forum-diskusi/postSetting/lapor.php?id=" + postId;
    }
}
</script>