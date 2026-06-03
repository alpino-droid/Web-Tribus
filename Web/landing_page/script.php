<?php
include '../koneksi.php';

// Ambil SEMUA data suku dari database (tanpa terkecuali)
$query = "SELECT * FROM suku ORDER BY id ASC";
$result = mysqli_query($conn, $query);

$allSuku = [];
while ($row = mysqli_fetch_assoc($result)) {
    $allSuku[] = $row;
}
?>

<script>
console.log("Script loaded - Data dari database");

// Fungsi untuk menampilkan modal kustom (pengganti alert())
function showCustomAlert(message) {
    const modal = document.getElementById('custom-alert-modal');
    const messageElement = document.getElementById('modal-message');
    const closeBtn = document.getElementById('modal-close-btn');

    if (!modal) return;
    
    messageElement.textContent = message;
    modal.style.display = 'flex';

    closeBtn.onclick = () => {
        modal.style.display = 'none';
    };
    
    modal.onclick = (e) => {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    };
}

// DATA SEMUA SUKU DARI DATABASE (SAMA PERSIS DENGAN landing_page.php)
const allSukuData = <?php 
    $sukuArray = [];
    foreach ($allSuku as $suku) {
        // Gunakan path yang SAMA PERSIS dengan di landing_page.php
        // yaitu: "../../" . $suku['thumbnail']
        $thumbnail = (!empty($suku['thumbnail'])) ? "../../" . $suku['thumbnail'] : "./images/default.jpg";
        $gambar_tradisi = (!empty($suku['gambar_tradisi'])) ? "../../" . $suku['gambar_tradisi'] : "./images/default-tradisi.jpg";
        $gambar_wilayah = (!empty($suku['gambar_wilayah'])) ? "../../" . $suku['gambar_wilayah'] : "./images/default-wilayah.jpg";
        $gambar_pengertian = (!empty($suku['gambar_pengertian'])) ? "../../" . $suku['gambar_pengertian'] : $thumbnail;
        
        $sukuArray[] = [
            'id' => $suku['id'],
            'nama_suku' => $suku['nama_suku'],
            'deskripsi' => $suku['pengertian'],
            'thumbnail' => $thumbnail,
            'gambar_tradisi' => $gambar_tradisi,
            'gambar_wilayah' => $gambar_wilayah,
            'gambar_pengertian' => $gambar_pengertian,
            'tradisi' => $suku['tradisi'],
            'wilayah' => $suku['wilayah']
        ];
    }
    echo json_encode($sukuArray);
?>;

console.log("Data suku dari database:", allSukuData);

// Fungsi untuk mengekstrak fakta dari deskripsi
function getFactsFromDeskripsi(deskripsi, sukuName) {
    if (!deskripsi || deskripsi.trim() === '') {
        return ["Informasi asal dan persebaran belum tersedia di database."];
    }
    
    let facts = [];
    
    if (deskripsi.includes('berasal dari')) {
        let match = deskripsi.match(/berasal dari([^\.]+)/i);
        if (match) facts.push(match[1].trim());
    }
    
    if (deskripsi.includes('tersebar di')) {
        let match = deskripsi.match(/tersebar di([^\.]+)/i);
        if (match) facts.push(match[1].trim());
    }
    
    if (deskripsi.includes('mendiami')) {
        let match = deskripsi.match(/mendiami([^\.]+)/i);
        if (match) facts.push(match[1].trim());
    }
    
    if (facts.length === 0) {
        facts = ["Informasi asal dan persebaran dapat dilihat pada deskripsi lengkap."];
    }
    
    return facts;
}

// Fungsi untuk mengubah teks tradisi menjadi array
function getTradisiArray(tradisiText) {
    if (!tradisiText || tradisiText.trim() === '') {
        return ["Informasi tradisi belum tersedia di database."];
    }
    
    if (tradisiText.includes('\n')) {
        return tradisiText.split('\n').filter(item => item.trim().length > 0);
    }
    
    if (tradisiText.includes('.') && tradisiText.length > 100) {
        let items = tradisiText.split('.').filter(item => item.trim().length > 0);
        return items.map(item => item.trim() + '.');
    }
    
    return [tradisiText];
}

// Fungsi untuk mendapatkan tagline dari database
function getTaglineFromDb(deskripsi, sukuName) {
    if (deskripsi && deskripsi.length > 0) {
        let firstSentence = deskripsi.split('.')[0];
        if (firstSentence.length > 50) {
            return firstSentence.substring(0, 100) + '...';
        }
        return firstSentence;
    }
    return `Suku ${sukuName} - Warisan budaya Indonesia`;
}

// Fungsi untuk mendapatkan bahasa dari database
function getBahasaFromDb(deskripsi, sukuName) {
    if (deskripsi && deskripsi.toLowerCase().includes('bahasa')) {
        let match = deskripsi.match(/bahasa([^\.]+)/i);
        if (match) return match[1].trim();
    }
    return "Informasi bahasa akan ditambahkan.";
}

// Fungsi untuk menampilkan halaman detail suku
function showSukuDetail(sukuName) {
    console.log("Menampilkan detail untuk:", sukuName);
    
    const data = allSukuData.find(s => s.nama_suku === sukuName);
    
    if (!data) {
        showCustomAlert(`Data untuk Suku ${sukuName} tidak ditemukan di database.`);
        return;
    }

    const mainContentWrapper = document.getElementById('main-content-wrapper');
    const heroSection = document.getElementById('hero-section-home');
    const detailContainer = document.getElementById('suku-detail-container');
    
    if (mainContentWrapper) mainContentWrapper.style.display = 'none';
    if (heroSection) heroSection.style.display = 'none';

    detailContainer.style.display = 'block';

    const nameEl = document.getElementById('suku-detail-name');
    if (nameEl) nameEl.textContent = `Suku ${data.nama_suku}`;
    
    const deskripsiEl = document.getElementById('suku-detail-deskripsi');
    if (deskripsiEl) deskripsiEl.textContent = data.deskripsi || "Deskripsi belum tersedia di database.";
    
    // GAMBAR PENGERTIAN - menggunakan gambar_pengertian atau thumbnail
    const imgPengertian = document.getElementById('suku-detail-image-1');
    if (imgPengertian) {
        imgPengertian.src = data.gambar_pengertian;
        imgPengertian.alt = `Suku ${data.nama_suku}`;
        imgPengertian.onerror = function() {
            this.src = data.thumbnail;
            this.onerror = function() {
                this.src = './images/default.jpg';
            };
        };
    }

    // FAKTA
    const factsUl = document.getElementById('suku-detail-facts');
    if (factsUl) {
        const facts = getFactsFromDeskripsi(data.deskripsi, data.nama_suku);
        factsUl.innerHTML = '';
        facts.forEach(fact => {
            const li = document.createElement('li');
            li.textContent = fact;
            factsUl.appendChild(li);
        });
    }

    // GAMBAR TRADISI
    const imgTradisi = document.getElementById('suku-detail-image-tradisi');
    if (imgTradisi) {
        imgTradisi.src = data.gambar_tradisi;
        imgTradisi.alt = `Tradisi Suku ${data.nama_suku}`;
        imgTradisi.onerror = function() {
            this.src = './images/default-tradisi.jpg';
        };
    }

    // DAFTAR TRADISI
    const tradisiUl = document.getElementById('suku-detail-tradisi-list');
    if (tradisiUl) {
        const tradisiArray = getTradisiArray(data.tradisi);
        tradisiUl.innerHTML = '';
        tradisiArray.forEach(tradisi => {
            const li = document.createElement('li');
            li.textContent = tradisi;
            tradisiUl.appendChild(li);
        });
    }
    
    // GAMBAR WILAYAH
    const imgWilayah = document.getElementById('suku-detail-image-wilayah');
    if (imgWilayah) {
        imgWilayah.src = data.gambar_wilayah;
        imgWilayah.alt = `Peta Wilayah Suku ${data.nama_suku}`;
        imgWilayah.onerror = function() {
            this.src = './images/default-wilayah.jpg';
        };
    }

    // WILAYAH
    const wilayahDesc = document.getElementById('suku-detail-wilayah-desc');
    if (wilayahDesc) {
        wilayahDesc.textContent = data.wilayah || "Informasi wilayah belum tersedia di database.";
    }
    
    // BAHASA
    const bahasaElem = document.getElementById('suku-detail-bahasa');
    if (bahasaElem) {
        bahasaElem.innerHTML = `<strong>Bahasa Khas:</strong> ${getBahasaFromDb(data.deskripsi, data.nama_suku)}`;
    }

    detailContainer.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Fungsi untuk kembali ke halaman utama 
function showHome() {
    const mainContentWrapper = document.getElementById('main-content-wrapper');
    const heroSection = document.getElementById('hero-section-home');
    const detailContainer = document.getElementById('suku-detail-container');

    if (mainContentWrapper) mainContentWrapper.style.display = 'block';
    if (heroSection) heroSection.style.display = 'block';
    
    if (detailContainer) detailContainer.style.display = 'none';

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// ========== HERO SLIDER ==========
function initHeroSlider() {
    const heroSlides = document.getElementById('heroSlides');
    const heroPrevBtn = document.getElementById('heroPrev');
    const heroNextBtn = document.getElementById('heroNext');
    const heroDots = document.querySelectorAll('.dot');
    
    if (!heroSlides || heroDots.length === 0) {
        console.log("Hero slider elements not found");
        return;
    }
    
    let heroCurrentIndex = 0;
    let heroTotalSlides = document.querySelectorAll('.hero-slide').length;
    let heroAutoPlayInterval;

    function updateHeroSlide() {
        if (heroSlides) {
            heroSlides.style.transform = `translateX(-${heroCurrentIndex * 100}%)`;
        }
        heroDots.forEach((dot, index) => {
            if (index === heroCurrentIndex) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }

    function nextHeroSlide() {
        heroCurrentIndex = (heroCurrentIndex + 1) % heroTotalSlides;
        updateHeroSlide();
        resetHeroAutoPlay();
    }

    function prevHeroSlide() {
        heroCurrentIndex = (heroCurrentIndex - 1 + heroTotalSlides) % heroTotalSlides;
        updateHeroSlide();
        resetHeroAutoPlay();
    }

    function goToHeroSlide(index) {
        heroCurrentIndex = index;
        updateHeroSlide();
        resetHeroAutoPlay();
    }

    function resetHeroAutoPlay() {
        if (heroAutoPlayInterval) {
            clearInterval(heroAutoPlayInterval);
        }
        heroAutoPlayInterval = setInterval(nextHeroSlide, 5000);
    }

    if (heroNextBtn) heroNextBtn.addEventListener('click', nextHeroSlide);
    if (heroPrevBtn) heroPrevBtn.addEventListener('click', prevHeroSlide);

    heroDots.forEach((dot, index) => {
        dot.addEventListener('click', () => goToHeroSlide(index));
    });

    resetHeroAutoPlay();

    const heroContainer = document.querySelector('.hero-slider-container');
    if (heroContainer) {
        heroContainer.addEventListener('mouseenter', () => {
            if (heroAutoPlayInterval) clearInterval(heroAutoPlayInterval);
        });
        heroContainer.addEventListener('mouseleave', () => {
            heroAutoPlayInterval = setInterval(nextHeroSlide, 5000);
        });
    }
    
    console.log("Hero slider initialized with " + heroTotalSlides + " images");
}

// Event listener setelah DOM siap
document.addEventListener('DOMContentLoaded', () => {
    console.log("DOM ready");
    
    // Inisialisasi Hero Slider
    initHeroSlider();
    
    const sukuSlider = document.getElementById('suku-slider');
    const sliderPrev = document.getElementById('slider-prev');
    const sliderNext = document.getElementById('slider-next');
    const backToHomeBtn = document.getElementById('back-to-home');
    const sukuCards = document.querySelectorAll('.suku-card');
    
    console.log("Jumlah kartu suku:", sukuCards.length);

    // Event slider next
    if (sukuSlider && sliderNext) {
        sliderNext.addEventListener('click', () => {
            const card = sukuSlider.querySelector('.suku-card');
            const scrollDistance = card ? card.offsetWidth + 20 : 300;
            sukuSlider.scrollBy({ left: scrollDistance, behavior: 'smooth' });
        });
    }

    // Event slider prev
    if (sukuSlider && sliderPrev) {
        sliderPrev.addEventListener('click', () => {
            const card = sukuSlider.querySelector('.suku-card');
            const scrollDistance = card ? card.offsetWidth + 20 : 300;
            sukuSlider.scrollBy({ left: -scrollDistance, behavior: 'smooth' });
        });
    }

    // Event klik pada kartu suku
    sukuCards.forEach((card, index) => {
        card.addEventListener('click', (e) => {
            e.stopPropagation();
            const sukuName = card.getAttribute('data-suku-name');
            console.log(`Kartu ${index} diklik:`, sukuName);
            if (sukuName) {
                showSukuDetail(sukuName);
            } else {
                showCustomAlert('Nama suku tidak ditemukan pada kartu ini.');
            }
        });
    });

    // Event tombol kembali ke home
    if (backToHomeBtn) {
        backToHomeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            showHome();
        });
    }

    // Tampilkan home saat pertama kali
    showHome();
});
</script>