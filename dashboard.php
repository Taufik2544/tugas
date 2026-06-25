<?php
require_once '../config.php';

// Check if administrator is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$success_msg = '';
$error_msg = '';

// Create upload directory if not exists
$uploadDir = '../uploads';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// ----------------------------------------------------
// Action Handler: Update General Settings
// ----------------------------------------------------
if (isset($_POST['update_settings'])) {
    $target_name = isset($_POST['target_name']) ? trim($_POST['target_name']) : '';
    $countdown_date = isset($_POST['countdown_date']) ? trim($_POST['countdown_date']) : '';
    $love_letter = isset($_POST['love_letter']) ? trim($_POST['love_letter']) : '';

    if (empty($target_name) || empty($countdown_date) || empty($love_letter)) {
        $error_msg = 'Nama target, tanggal hitung mundur, dan isi surat tidak boleh kosong!';
    } else {
        set_setting('target_name', $target_name);
        set_setting('countdown_date', $countdown_date);
        set_setting('love_letter', $love_letter);
        $success_msg = 'Pengaturan umum berhasil disimpan!';

        // Handle Target Photo Upload
        if (isset($_FILES['target_photo']) && $_FILES['target_photo']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['target_photo']['tmp_name'];
            $fileName = $_FILES['target_photo']['name'];
            $fileSize = $_FILES['target_photo']['size'];
            $fileType = $_FILES['target_photo']['type'];
            
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
            
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'svg', 'gif'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                if ($fileSize < 5000000) { // Limit to 5MB
                    $newFileName = 'target_' . time() . '.' . $fileExtension;
                    $dest_path = $uploadDir . '/' . $newFileName;
                    
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        // Delete old target photo file if it was custom
                        $old_photo = get_setting('target_photo');
                        if ($old_photo && strpos($old_photo, 'uploads/') === 0 && file_exists('../' . $old_photo)) {
                            unlink('../' . $old_photo);
                        }
                        
                        set_setting('target_photo', 'uploads/' . $newFileName);
                        $success_msg .= ' Foto target berhasil diperbarui!';
                    } else {
                        $error_msg .= ' Gagal memindahkan file foto target.';
                    }
                } else {
                    $error_msg .= ' Ukuran foto target terlalu besar (maksimal 5MB).';
                }
            } else {
                $error_msg .= ' Format foto target tidak valid (diizinkan: JPG, PNG, SVG, GIF).';
            }
        }

        // Handle Background Music Upload
        if (isset($_FILES['bg_music']) && $_FILES['bg_music']['error'] === UPLOAD_ERR_OK) {
            $fileTmpPath = $_FILES['bg_music']['tmp_name'];
            $fileName = $_FILES['bg_music']['name'];
            $fileSize = $_FILES['bg_music']['size'];
            
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
            
            $allowedExtensions = ['mp3', 'wav', 'ogg'];
            
            if (in_array($fileExtension, $allowedExtensions)) {
                if ($fileSize < 20971520) { // Limit to 20MB
                    $newFileName = 'music_' . time() . '.' . $fileExtension;
                    $dest_path = $uploadDir . '/' . $newFileName;
                    
                    if (move_uploaded_file($fileTmpPath, $dest_path)) {
                        // Delete old music file if it was custom
                        $old_music = get_setting('bg_music');
                        if ($old_music && strpos($old_music, 'uploads/') === 0 && file_exists('../' . $old_music)) {
                            unlink('../' . $old_music);
                        }
                        
                        set_setting('bg_music', 'uploads/' . $newFileName);
                        $success_msg .= ' Musik latar berhasil diperbarui!';
                    } else {
                        $error_msg .= ' Gagal memindahkan file musik.';
                    }
                } else {
                    $error_msg .= ' Ukuran file musik terlalu besar (maksimal 20MB).';
                }
            } else {
                $error_msg .= ' Format file musik tidak valid (diizinkan: MP3, WAV, OGG).';
            }
        }
    }
}

// ----------------------------------------------------
// Action Handler: Reset Proposal Response to Pending
// ----------------------------------------------------
if (isset($_POST['reset_proposal'])) {
    set_setting('proposal_response', 'PENDING');
    set_setting('proposal_response_time', null);
    $success_msg = 'Status pernyataan berhasil direset menjadi PENDING!';
}

// ----------------------------------------------------
// Action Handler: Add Image to Gallery
// ----------------------------------------------------
if (isset($_POST['add_gallery'])) {
    $caption = isset($_POST['caption']) ? trim($_POST['caption']) : '';

    if (isset($_FILES['gallery_img']) && $_FILES['gallery_img']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['gallery_img']['tmp_name'];
        $fileName = $_FILES['gallery_img']['name'];
        $fileSize = $_FILES['gallery_img']['size'];
        
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            if ($fileSize < 8000000) { // Limit to 8MB
                $newFileName = 'gallery_' . time() . '_' . rand(100, 999) . '.' . $fileExtension;
                $dest_path = $uploadDir . '/' . $newFileName;
                
                if (move_uploaded_file($fileTmpPath, $dest_path)) {
                    // Save to DB
                    try {
                        $dbPath = 'uploads/' . $newFileName;
                        $stmt = $pdo->prepare("INSERT INTO `gallery` (`image_path`, `caption`) VALUES (?, ?)");
                        $stmt->execute([$dbPath, $caption]);
                        $success_msg = 'Foto something berhasil ditambahkan ke galeri!';
                    } catch (PDOException $e) {
                        $error_msg = 'Gagal menyimpan data foto ke database.';
                    }
                } else {
                    $error_msg = 'Gagal menyimpan file foto galeri.';
                }
            } else {
                $error_msg = 'Ukuran foto terlalu besar (maksimal 8MB).';
            }
        } else {
            $error_msg = 'Format file foto tidak valid (diizinkan: JPG, PNG, GIF).';
        }
    } else {
        $error_msg = 'Silakan pilih foto terlebih dahulu!';
    }
}

// ----------------------------------------------------
// Action Handler: Delete Image from Gallery
// ----------------------------------------------------
if (isset($_GET['delete_gallery'])) {
    $gallery_id = (int)$_GET['delete_gallery'];
    try {
        // Fetch path first to delete file from disk
        $stmt = $pdo->prepare("SELECT `image_path` FROM `gallery` WHERE `id` = ?");
        $stmt->execute([$gallery_id]);
        $img = $stmt->fetch();
        
        if ($img) {
            $fullPath = '../' . $img['image_path'];
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
            
            // Delete DB record
            $deleteStmt = $pdo->prepare("DELETE FROM `gallery` WHERE `id` = ?");
            $deleteStmt->execute([$gallery_id]);
            
            $success_msg = 'Foto kenangan berhasil dihapus!';
        }
    } catch (PDOException $e) {
        $error_msg = 'Gagal menghapus foto dari database.';
    }
}

// ----------------------------------------------------
// Action Handler: Delete Guestbook Message
// ----------------------------------------------------
if (isset($_GET['delete_gb'])) {
    $gb_id = (int)$_GET['delete_gb'];
    try {
        $stmt = $pdo->prepare("DELETE FROM `guestbook` WHERE `id` = ?");
        $stmt->execute([$gb_id]);
        $success_msg = 'Pesan berhasil dihapus!';
    } catch (PDOException $e) {
        $error_msg = 'Gagal menghapus tamu.';
    }
}

// ----------------------------------------------------
// Action Handler: Change Admin Password
// ----------------------------------------------------
if (isset($_POST['change_password'])) {
    $old_pass = isset($_POST['old_password']) ? $_POST['old_password'] : '';
    $new_pass = isset($_POST['new_password']) ? $_POST['new_password'] : '';
    $confirm_pass = isset($_POST['confirm_password']) ? $_POST['confirm_password'] : '';

    if (empty($old_pass) || empty($new_pass) || empty($confirm_pass)) {
        $error_msg = 'Semua field password wajib diisi!';
    } elseif ($new_pass !== $confirm_pass) {
        $error_msg = 'Password baru dan konfirmasi password tidak cocok!';
    } else {
        try {
            // Check old password
            $stmt = $pdo->prepare("SELECT * FROM `users` WHERE `username` = ?");
            $stmt->execute([$_SESSION['admin_username']]);
            $user = $stmt->fetch();

            if ($user && password_verify($old_pass, $user['password'])) {
                // Update with new password
                $newHash = password_hash($new_pass, PASSWORD_DEFAULT);
                $updateStmt = $pdo->prepare("UPDATE `users` SET `password` = ? WHERE `username` = ?");
                $updateStmt->execute([$newHash, $_SESSION['admin_username']]);
                
                $success_msg = 'Password admin berhasil diubah!';
            } else {
                $error_msg = 'Password lama salah!';
            }
        } catch (PDOException $e) {
            $error_msg = 'Terjadi kesalahan sistem saat mengubah password.';
        }
    }
}

// ----------------------------------------------------
// Fetch Current Settings and Lists
// ----------------------------------------------------
$target_name = get_setting('target_name', 'Dia ❤️');
$target_photo = get_setting('target_photo', 'assets/images/default-avatar.svg');
$countdown_date = get_setting('countdown_date', '2025-01-01 00:00:00');
$love_letter = get_setting('love_letter', '');
$bg_music = get_setting('bg_music', 'assets/music/default-romance.mp3');
$proposal_response = get_setting('proposal_response', 'PENDING');
$proposal_response_time = get_setting('proposal_response_time', '');

// Convert datetime local format
$countdown_date_formatted = date('Y-m-d\TH:i', strtotime($countdown_date));

// Fetch gallery images
$gallery_images = [];
try {
    $gallery_stmt = $pdo->query("SELECT * FROM `gallery` ORDER BY `id` DESC");
    $gallery_images = $gallery_stmt->fetchAll();
} catch (PDOException $e) {}

// Fetch guestbook messages
$guestbook_messages = [];
try {
    $guestbook_stmt = $pdo->query("SELECT * FROM `guestbook` ORDER BY `id` DESC");
    $guestbook_messages = $guestbook_stmt->fetchAll();
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Kontrol Admin - Website Romantis ⚙️</title>
    <!-- Bootstrap 5 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8f9fa;
        }
        .navbar-brand {
            font-weight: 700;
            color: #7a54b3 !important;
        }
        .navbar-admin {
            background-color: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }
        .card-custom {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            background: white;
        }
        .card-header-custom {
            background: linear-gradient(135deg, #7a54b3, #ff7597);
            color: white;
            border-top-left-radius: 15px !important;
            border-top-right-radius: 15px !important;
            font-weight: 600;
            padding: 15px 20px;
        }
        .preview-img {
            max-width: 120px;
            border-radius: 10px;
            border: 2px solid #ddd;
            display: block;
            margin-bottom: 10px;
        }
        .response-box {
            border-radius: 15px;
            padding: 20px;
            text-align: center;
        }
        .response-pending {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeeba;
        }
        .response-accepted {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .thumbnail-gallery {
            width: 80px;
            height: 60px;
            object-fit: cover;
            border-radius: 5px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-admin mb-4">
        <div class="container">
            <a class="navbar-brand" href="../index.php" target="_blank">⚙️ Romance Site Admin</a>
            <div class="d-flex align-items-center">
                <span class="me-3 text-muted">Halo, <strong><?= sanitize($_SESSION['admin_username']) ?></strong></span>
                <a href="logout.php" class="btn btn-outline-danger btn-sm">Keluar 🚪</a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">

        <!-- Alerts -->
        <?php if (!empty($success_msg)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= sanitize($success_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= sanitize($error_msg) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row">
            <!-- Left Column: Proposal Status & General Settings -->
            <div class="col-lg-7">
                
                <!-- Proposal Status -->
                <div class="card card-custom">
                    <div class="card-header-custom">Pernyataan Perasaan Status</div>
                    <div class="card-body">
                        <?php if ($proposal_response === 'ACCEPTED'): ?>
                            <div class="response-box response-accepted">
                                <h3 style="font-size: 2.5rem; margin-bottom: 10px;">💖</h3>
                                <h4>Diterima!</h4>
                                <p class="mb-2"><strong><?= sanitize($target_name) ?></strong> telah menerima perasaan Anda.</p>
                                <small class="text-muted d-block">Waktu menjawab: <?= date('d M Y, H:i:s', strtotime($proposal_response_time)) ?></small>
                                
                                <form method="POST" action="" class="mt-3">
                                    <button type="submit" name="reset_proposal" class="btn btn-outline-secondary btn-sm" onclick="return confirm('Apakah Anda yakin ingin me-reset status menjadi PENDING untuk pengujian kembali?')">
                                        Reset Status (Uji Coba Kembali)
                                    </button>
                                </form>
                            </div>
                        <?php else: ?>
                            <div class="response-box response-pending">
                                <h3 style="font-size: 2.5rem; margin-bottom: 10px;">⏳</h3>
                                <h4>Menunggu Jawaban...</h4>
                                <p class="mb-0"><strong><?= sanitize($target_name) ?></strong> belum mengklik tombol "Aku Mau ❤️".</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- General Configuration Form -->
                <div class="card card-custom">
                    <div class="card-header-custom">Konfigurasi Umum Website</div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label for="target_name" class="form-label">Nama Orang yang Dituju (Target) <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="target_name" name="target_name" value="<?= sanitize($target_name) ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="countdown_date" class="form-label">Tanggal Pertama Kali Mengenal / Jadian <span class="text-danger">*</span></label>
                                <input type="datetime-local" class="form-control" id="countdown_date" name="countdown_date" value="<?= sanitize($countdown_date_formatted) ?>" required>
                                <small class="text-muted">Digunakan untuk menghitung maju seberapa lama Anda berdua saling mengenal.</small>
                            </div>

                            <div class="mb-3">
                                <label for="love_letter" class="form-label">Surat Panjang Ungkapan Perasaan <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="love_letter" name="love_letter" rows="8" required><?= sanitize($love_letter) ?></textarea>
                                <small class="text-muted">Surat ini akan memiliki animasi mengetik yang realistis pada halaman utama.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-block">Foto Target Saat Ini</label>
                                <img src="../<?= sanitize($target_photo) ?>" alt="Target Photo" class="preview-img">
                                <label for="target_photo" class="form-label">Ganti Foto Target</label>
                                <input class="form-control" type="file" id="target_photo" name="target_photo" accept="image/*">
                                <small class="text-muted">Ukuran maksimal 5MB. Format: JPG, PNG, SVG, GIF.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label d-block">Musik Latar Saat Ini</label>
                                <code class="d-block mb-2"><?= sanitize($bg_music) ?></code>
                                <label for="bg_music" class="form-label">Ganti Musik Latar (.mp3)</label>
                                <input class="form-control" type="file" id="bg_music" name="bg_music" accept="audio/mp3, audio/wav, audio/ogg">
                                <small class="text-muted">Ukuran maksimal 20MB. Format: MP3, WAV, OGG.</small>
                            </div>

                            <div class="d-grid mt-4">
                                <button type="submit" name="update_settings" class="btn btn-primary btn-lg" style="background: #7a54b3; border: none;">
                                    Simpan Perubahan Settings ✨
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            <!-- Right Column: Gallery Manager & Guestbook & Security -->
            <div class="col-lg-5">

                <!-- Memories Gallery Manager -->
                <div class="card card-custom">
                    <div class="card-header-custom">Kelola Foto Something 📸</div>
                    <div class="card-body">
                        <!-- Upload Form -->
                        <form method="POST" action="" enctype="multipart/form-data" class="mb-4 pb-3 border-bottom">
                            <h5 class="card-title text-muted mb-3">Tambah Foto Kenangan Baru</h5>
                            <div class="mb-3">
                                <label for="gallery_img" class="form-label">Pilih Foto <span class="text-danger">*</span></label>
                                <input class="form-control" type="file" id="gallery_img" name="gallery_img" accept="image/*" required>
                                <small class="text-muted">Ukuran maksimal 8MB. Format: JPG, PNG, GIF.</small>
                            </div>
                            <div class="mb-3">
                                <label for="caption" class="form-label">Keterangan Foto (Caption)</label>
                                <input type="text" class="form-control" id="caption" name="caption" placeholder="Contoh: Momen makan malam pertama...">
                            </div>
                            <button type="submit" name="add_gallery" class="btn btn-sm btn-pink text-white w-100" style="background-color: #ff7597;">
                                Unggah & Tambahkan Momen 🚀
                            </button>
                        </form>

                        <!-- Images List -->
                        <h5 class="card-title text-muted mb-3">Daftar Foto Saat Ini (Total: <?= count($gallery_images) ?>)</h5>
                        <?php if (count($gallery_images) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-align-middle align-middle">
                                    <thead>
                                        <tr>
                                            <th>Foto</th>
                                            <th>Caption</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($gallery_images as $img): ?>
                                            <tr>
                                                <td>
                                                    <img src="../<?= sanitize($img['image_path']) ?>" class="thumbnail-gallery" alt="Thumb">
                                                </td>
                                                <td><small><?= sanitize($img['caption']) ?></small></td>
                                                <td>
                                                    <a href="?delete_gallery=<?= $img['id'] ?>" class="btn btn-danger btn-sm px-2 py-1" onclick="return confirm('Hapus foto kenangan ini?')">
                                                        Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center my-3">Belum ada foto kenangan yang diunggah.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Guestbook Messages List -->
                <div class="card card-custom">
                    <div class="card-header-custom">Pesan Untuk Lelaki ini supaya menjadi lebih baik 💬</div>
                    <div class="card-body">
                        <div style="max-height: 350px; overflow-y: auto;">
                            <?php if (count($guestbook_messages) > 0): ?>
                                <?php foreach ($guestbook_messages as $msg): ?>
                                    <div class="p-3 mb-3 border rounded-3 position-relative">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <strong><?= sanitize($msg['name']) ?></strong>
                                            <span class="badge bg-light text-dark" style="font-size: 0.75rem;">
                                                <?= date('d M Y, H:i', strtotime($msg['created_at'])) ?>
                                            </span>
                                        </div>
                                        <p class="my-2 small text-secondary" style="white-space: pre-wrap;"><?= sanitize($msg['message']) ?></p>
                                        <div class="text-end">
                                            <a href="?delete_gb=<?= $msg['id'] ?>" class="btn btn-link btn-sm text-danger text-decoration-none p-0" onclick="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                                Hapus Pesan 🗑️
                                            </a>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-muted text-center py-3">Belum ada pesan masuk di buku tamu.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Change Password Credentials -->
                <div class="card card-custom">
                    <div class="card-header-custom">Ubah Password Admin 🔑</div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="old_password" class="form-label">Password Lama <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="old_password" name="old_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="new_password" class="form-label">Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="new_password" name="new_password" required>
                            </div>
                            <div class="mb-3">
                                <label for="confirm_password" class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                            </div>
                            <button type="submit" name="change_password" class="btn btn-outline-dark btn-sm w-100">
                                Perbarui Password 🔐
                            </button>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- Bootstrap 5 Bundle with Popper JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
