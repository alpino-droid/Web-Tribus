<?php
include '../../koneksi.php';

if(isset($_GET['id'])) {
    $id_posting = $_GET['id'];
    
    // Ambil data KOMENTAR
    $query_komentar = "SELECT c.*, a.username FROM comment c JOIN akun a ON c.id_akun = a.id WHERE c.id_posting = '$id_posting'";
    $result_komentar = mysqli_query($conn, $query_komentar);
    
    if(mysqli_num_rows($result_komentar) > 0) {
        // Tampilkan semua komentar
        while($data = mysqli_fetch_assoc($result_komentar)):
?>
<div class="comments-section">
    <div class="comments-header">💬 Komentar</div>

    <div class="comment-item">
        <div class="comment-avatar" style="background-color: #2196F3;">
            <?php echo strtoupper(substr($data['username'], 0, 2)); ?>
        </div>
        <div class="comment-content">
            <div>
                <span class="comment-author"><?php echo $data['username']; ?></span>
                    <span class="comment-time"><?php echo date('d M Y', strtotime($data['tanggal'])); ?></span>
                </div>
            <div class="comment-text">
                <?php echo nl2br(htmlspecialchars($data['isi_comment'])); ?>
            </div>
            <div class="comment-actions">
                <button>👍 Suka</button>
                <button>💬 Balas</button>
            </div>
        </div>
    </div>
</div>
<?php
        endwhile;
    } else {
        echo "<p style='text-align:center; padding:20px;'>Belum ada komentar.</p>";
    }
} else {
    echo "ID postingan tidak diberikan.";
    exit;
}
?>