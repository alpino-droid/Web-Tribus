<?php
// Ambil keyword pencarian
$keyword = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$keyword = trim($keyword);

// Query pencarian dengan 3 tabel: akun, posting, dan tags
$query = "SELECT posting.*, akun.username, akun.foto_profil, tags.name as tag_name
          FROM posting 
          JOIN akun ON posting.id_akun = akun.id 
          JOIN tags ON posting.id_tag = tags.id 
          WHERE posting.isi LIKE '%$keyword%' 
          OR akun.username LIKE '%$keyword%'
          OR tags.name LIKE '%$keyword%'
          ORDER BY posting.id DESC";

$result = mysqli_query($conn, $query);

if(!$result) {
    die("Error: " . mysqli_error($conn));
}

// Cek apakah ada data
if(mysqli_num_rows($result) > 0) {
    while($data = mysqli_fetch_assoc($result)) {

        // Query hitung komentar
        $query2 = "SELECT COUNT(*) AS comment_count FROM comment WHERE id_posting = " . $data['id'];
        $result2 = mysqli_query($conn, $query2);
        $data2 = mysqli_fetch_assoc($result2);

        // Tentukan URL foto profil
        $fotoProfil = !empty($data['foto_profil']) 
            ? "./upload/foto_profil/" . $data['foto_profil'] 
            : "./upload/foto_profil/image.png";
        
        // Path gambar postingan
        $gambarPosting = !empty($data['gambar']) 
            ? "./" . $data['gambar'] 
            : "";
        
        // Ambil 100 karakter pertama dari isi sebagai judul
        $judul = substr(strip_tags($data['isi']), 0, 100);
        $isi = $data['isi'];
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
        
        <!-- Tampilkan tag suku -->
        <div class="tag-name">
            🏷️ <?php echo htmlspecialchars($data['tag_name'] ?? 'Umum'); ?>
        </div>
        
        <div class="discussion-title">
            <?php echo $judul; ?>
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
        <a href="comment/commen.php?id=<?php echo $data['id']; ?>">
            <button class="join-discussion-btn">Masuk Diskusi</button>
        </a>
        <div class="stats">
            <span class="comment-count"><?php echo $data2['comment_count'] ?? 0; ?></span>
            <span class="like-count"><?php echo isset($dataLike['like_count']) ? $dataLike['like_count'] : ($dataLike['suka'] ?? '0'); ?></span>
        </div>
    </div>
</div>

<?php 
    }
} else {
    echo "<p style='text-align:center; padding:20px;'>Tidak ada hasil ditemukan untuk keyword: <strong>" . htmlspecialchars($keyword) . "</strong></p>";
}
?>

<style>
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
    border: none;
    cursor: pointer;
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

.stats .comment-count::before { content: '💬'; margin-right: 4px; }
.stats .like-count::before { content: '👍'; margin-right: 4px; }
</style>