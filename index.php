<?php
require_once 'config.php';

// Fetch dynamic settings from database
$target_name = get_setting('target_name', 'Dia ❤️');
$target_photo = get_setting('target_photo', 'assets/images/default-avatar.svg');
$countdown_date = get_setting('countdown_date', '2025-01-01 00:00:00');
$love_letter = get_setting('love_letter', '');
$bg_music = get_setting('bg_music', 'assets/music/default-romance.mp3');
$proposal_response = get_setting('proposal_response', 'PENDING');

// Fetch gallery images
try {
    $gallery_stmt = $pdo->query("SELECT * FROM `gallery` ORDER BY `id` DESC");
    $gallery_images = $gallery_stmt->fetchAll();
} catch (PDOException $e) {
    $gallery_images = [];
}

// Fetch guestbook messages
try {
    $guestbook_stmt = $pdo->query("SELECT * FROM `guestbook` ORDER BY `id` DESC");
    $guestbook_messages = $guestbook_stmt->fetchAll();
} catch (PDOException $e) {
    $guestbook_messages = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sesuatu Untukmu ❤️</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Ada sesuatu penting yang ingin aku sampaikan kepadamu. Buka surat digital ini khusus untukmu.">
    <meta name="keywords" content="surat cinta, romantis, surat digital, cinta, lamaran">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/style.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <!-- Or fallback link -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    
    <!-- AOS Library CSS -->
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    
    <!-- Custom Style -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Heart Loading Screen -->
    <div id="loading-screen">
        <div class="heart-loader"></div>
    </div>

    <!-- Falling Hearts Canvas background -->
    <canvas id="hearts-canvas"></canvas>

    <!-- Floating Audio Control -->
    <audio id="romantic-audio" loop src="<?= sanitize($bg_music) ?>"></audio>
    <button class="audio-control-btn muted" id="audio-toggle" title="Putar/Jeda Musik">🔇</button>

    <!-- Hero Section -->
    <header class="hero-section container">
        <div class="target-avatar-container" data-aos="zoom-in" data-aos-duration="1000">
            <div class="avatar-decoration"></div>
            <img src="<?= sanitize($target_photo) ?>" alt="Target Photo" class="target-avatar">
        </div>
        <h1 class="hero-title" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
            Ada Sesuatu yang Ingin Aku Sampaikan ❤️
        </h1>
        <p class="hero-subtitle lead" data-aos="fade-up" data-aos-delay="500" data-aos-duration="800">
            Khusus untuk kamu, <strong><?= sanitize($target_name) ?></strong>
        </p>
        <button class="btn btn-romantic btn-lg px-5 py-3" id="open-btn" data-aos="fade-up" data-aos-delay="700" data-aos-duration="800">
            Klik untuk Membuka Pesan
        </button>
    </header>

    <!-- Main Content Section (Initially Hidden) -->
    <main id="content-section" class="container py-5">
        
        <!-- Countdown Section -->
        <section class="row justify-content-center mb-5 text-center" data-aos="fade-up">
            <div class="col-md-8">
                <div class="glass-card p-4">
                    <h2 class="romantic-font mb-4 text-pink" style="color: var(--dark-pink); font-weight: 700;">
                        Waktu yang Telah Kita Lalui Bersama ✨
                    </h2>
                    <div id="countdown-timer" data-start="<?= sanitize($countdown_date) ?>" class="d-flex justify-content-center flex-wrap">
                        <div class="countdown-box">
                            <span class="countdown-number" id="years">0</span>
                            <span class="countdown-label">Tahun</span>
                        </div>
                        <div class="countdown-box">
                            <span class="countdown-number" id="days">0</span>
                            <span class="countdown-label">Hari</span>
                        </div>
                        <div class="countdown-box">
                            <span class="countdown-number" id="hours">0</span>
                            <span class="countdown-label">Jam</span>
                        </div>
                        <div class="countdown-box">
                            <span class="countdown-number" id="minutes">0</span>
                            <span class="countdown-label">Menit</span>
                        </div>
                        <div class="countdown-box">
                            <span class="countdown-number" id="seconds">0</span>
                            <span class="countdown-label">Detik</span>
                        </div>
                    </div>
                    <p class="mt-3 text-muted">Sejak pertama kali kita mengenal satu sama lain.</p>
                </div>
            </div>
        </section>

        <!-- Gallery Memories Section -->
        <section class="row justify-content-center mb-5" data-aos="fade-up">
            <div class="col-md-10">
                <div class="glass-card">
                    <h2 class="romantic-font text-center mb-4" style="color: var(--dark-pink); font-weight: 700;">
                        Foto Something 📸
                    </h2>
                    <?php if (count($gallery_images) > 0): ?>
                        <div id="memoriesCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="4000">
                            <div class="carousel-inner rounded-4 shadow-sm">
                                <?php foreach ($gallery_images as $index => $img): ?>
                                    <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                                        <div class="gallery-item">
                                            <img src="<?= sanitize($img['image_path']) ?>" class="gallery-image" alt="Memory Image">
                                            <div class="gallery-caption">
                                                <h5><?= sanitize($img['caption']) ?></h5>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#memoriesCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#memoriesCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4 text-muted">
                            <p>Belum ada foto kenangan yang diunggah. Masuk ke halaman admin untuk menambahkan momen pertama bersamanya! 😊</p>
                        </div>
                    <?php endif; ?>                </div>
            </div>
        </section>

        <!-- Digital Letter Section -->
        <section class="row justify-content-center mb-5" data-aos="fade-up">
            <div class="col-md-8">
                <h2 class="romantic-font text-center mb-4" style="color: var(--dark-pink); font-weight: 700;">
                    Surat Digital Untukmu ✉️
                </h2>
                <div class="envelope-wrapper">
                    <div class="envelope-card">
                        <div class="envelope-header">
                            <h4 class="romantic-font" style="color: var(--dark-pink);">Teruntuk <?= sanitize($target_name) ?></h4>
                        </div>
                        <div class="letter-content" id="letter-text" data-text="<?= sanitize($love_letter) ?>">
                            <span class="text-muted">Membuka surat...</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Proposal/Pernyataan Section -->
        <section class="row justify-content-center mb-5" data-aos="zoom-in">
            <div class="col-md-8">
                <div class="glass-card proposal-box" id="proposal-card">
                    <?php if ($proposal_response === 'ACCEPTED'): ?>
                        <div class="text-center py-4">
                            <div style="font-size: 5rem; margin-bottom: 20px;">💖</div>
                            <h2 class="romantic-font text-pink mb-3" style="color: #e04d72; font-weight: 700;">
                                Terima kasih sudah menerima perasaanku ❤️
                            </h2>
                            <p class="lead" style="color: #7a54b3;">
                                Hari ini akan selalu menjadi hari yang paling indah dan bahagia untuk kita berdua.
                            </p>
                        </div>
                    <?php else: ?>
                        <h3 class="romantic-font mb-4" style="color: var(--dark-pink); font-weight: 700;">
                            Pernyataan Perasaanku 💘
                        </h3>
                        <p class="lead mb-4" style="line-height: 1.8; text-align: justify;">
                            Gw sudah lama menyimpan perasaan ini yang mungkin lu juga udah tau. Kehadiran lu membuat hari gw lebih berwarna. Gw tidak tahu bagaimana jawaban lu nanti, tapi gw pengen jujur bahwa gw suka sama lu dan ingin mengenalmu lebih dekat.
                        </p>
                        <div class="proposal-buttons">
                            <button class="btn btn-romantic btn-yes" id="btn-yes">
                                Aku Mau ❤️
                            </button>
                            <button class="btn btn-no" id="btn-no">
                                Kita Berteman Dulu 😊
                            </button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- Guestbook Section -->
        <section class="row justify-content-center mb-5" data-aos="fade-up">
            <div class="col-md-8">
                <div class="glass-card">
                    <h3 class="romantic-font text-center mb-4" style="color: var(--dark-pink); font-weight: 700;">
                        Tinggalkan Pesan' untuk lelaki ini (Pesan Tersembunyi) ✍️
                    </h3>
                    
                    <form id="guestbook-form" class="mb-4">
                        <div class="mb-3">
                            <label for="gb-name" class="form-label">Nama Anda</label>
                            <input type="text" class="form-control form-control-lg" id="gb-name" name="name" required placeholder="Tulis namamu..." maxlength="50">
                        </div>
                        <div class="mb-3">
                            <label for="gb-message" class="form-label">Pesan / Doa Manismu</label>
                            <textarea class="form-control form-control-lg" id="gb-message" name="message" rows="3" required placeholder="Tulis ucapan atau pesan indahmu di sini..." maxlength="500"></textarea>
                        </div>
                        <div class="text-center">
                            <button type="submit" class="btn btn-romantic btn-lg px-4">Kirim Pesan ✨</button>
                        </div>
                    </form>
                    
                    <hr class="my-4" style="border-top: 2px dashed var(--primary-pink); opacity: 0.3;">
                    
                    <h4 class="romantic-font mb-3" style="color: var(--dark-purple);">Pesan yang Masuk:</h4>
                    <div id="guestbook-list" style="max-height: 400px; overflow-y: auto; padding-right: 5px;">
                        <?php if (count($guestbook_messages) > 0): ?>
                            <?php foreach ($guestbook_messages as $msg): ?>
                                <div class="message-bubble">
                                    <div>
                                        <span class="message-author"><?= sanitize($msg['name']) ?></span>
                                        <span class="message-time"><?= date('d M Y, H:i', strtotime($msg['created_at'])) ?></span>
                                    </div>
                                    <div class="message-text"><?= nl2br(sanitize($msg['message'])) ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center py-4 text-muted" id="guestbook-empty">
                                <p>Belum ada pesan yang masuk. Jadilah yang pertama meninggalkan pesan manis! 💕</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer>
        <div class="container text-center">
            <p>Made with ❤️ for <?= sanitize($target_name) ?></p>
            <p class="text-muted" style="font-size: 0.8rem;">
                <a href="admin/login.php" class="text-decoration-none text-muted">Panel Admin ⚙️</a>
            </p>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Library JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- Confetti Logic -->
    <script src="assets/js/canvas-confetti.js"></script>
    
    <!-- Custom JS App -->
    <script src="assets/js/app.js"></script>
    
    <script>
        // Initialize Animate On Scroll (AOS)
        AOS.init({
            duration: 800,
            easing: 'ease-in-out',
            once: true
        });
    </script>
</body>
</html>
