<?php
/**
 * HALAMAN STATUS ANTRIAN - USER
 */
require_once 'db_connect.php';
require_once 'auth.php';

$queue_number = isset($_GET['number']) ? intval($_GET['number']) : 0;
$queue_data = null;

if ($queue_number > 0) {
    $query = "SELECT * FROM queue WHERE number = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $queue_number);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $queue_data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Antrian - Shuttle Bus</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-bus"></i>
                <h1>Antrian Shuttle Bus</h1>
            </div>
            <nav>
                <a href="index.php">Ambil Nomor</a>
                <a href="status.php" class="active">Status Antrian</a>
                <a href="admin.php">Admin</a>
                <?php if (is_logged_in()): ?>
                <span class="text-muted" style="margin-left:12px;">Halo, <?php echo htmlspecialchars(current_username()); ?></span>
                <a href="logout.php" class="btn btn-sm" style="margin-left:12px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
                <?php else: ?>
                <a href="login.php" class="btn btn-sm" style="margin-left:12px;"><i class="fas fa-right-to-bracket"></i> Login</a>
                <?php endif; ?>
            </nav>
        </header>

        <main class="content">
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-search"></i>
                    <h2>Cek Status Antrian</h2>
                </div>
                <div class="card-body">
                    <!-- Form Pencarian -->
                    <form method="GET" action="" class="search-form">
                        <div class="form-group">
                            <label for="number">Masukkan Nomor Antrian</label>
                            <div class="input-group">
                                <input type="number" id="number" name="number" 
                                       value="<?php echo $queue_number; ?>"
                                       placeholder="Contoh: 1, 2, 3..." 
                                       class="form-control" required>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Cari
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Hasil Status -->
                    <?php if ($queue_number > 0): ?>
                        <?php if ($queue_data): ?>
                            <div id="statusDisplay" class="status-display">
                                <div class="status-header">
                                    <h3>Nomor Antrian</h3>
                                    <div class="queue-number-big">
                                        <?php echo str_pad($queue_data['number'], 3, '0', STR_PAD_LEFT); ?>
                                    </div>
                                </div>

                                <div class="status-info">
                                    <div class="info-row">
                                        <span class="label"><i class="fas fa-user"></i> Nama:</span>
                                        <span class="value"><?php echo htmlspecialchars($queue_data['name']); ?></span>
                                    </div>
                                    <?php if (!empty($queue_data['destination'])): ?>
                                    <div class="info-row">
                                        <span class="label"><i class="fas fa-map-marker-alt"></i> Tujuan:</span>
                                        <span class="value"><?php echo htmlspecialchars($queue_data['destination']); ?></span>
                                    </div>
                                    <?php endif; ?>
                                    <?php if (!empty($queue_data['departure_time'])): ?>
                                    <div class="info-row">
                                        <span class="label"><i class="fas fa-clock"></i> Waktu Keberangkatan:</span>
                                        <span class="value"><?php echo date('H:i', strtotime($queue_data['departure_time'])); ?> WIB</span>
                                    </div>
                                    <?php endif; ?>
                                    <div class="info-row">
                                        <span class="label"><i class="fas fa-calendar"></i> Waktu Ambil:</span>
                                        <span class="value"><?php echo date('d/m/Y H:i', strtotime($queue_data['created_at'])); ?></span>
                                    </div>
                                    <div class="info-row">
                                        <span class="label"><i class="fas fa-signal"></i> Status:</span>
                                        <span class="value">
                                            <span class="badge badge-<?php echo $queue_data['status']; ?>">
                                                <?php 
                                                    $status_text = [
                                                        'waiting' => 'Menunggu',
                                                        'called' => 'Dipanggil',
                                                        'done' => 'Selesai'
                                                    ];
                                                    echo $status_text[$queue_data['status']];
                                                ?>
                                            </span>
                                        </span>
                                    </div>
                                </div>

                                <?php if ($queue_data['status'] == 'waiting'): ?>
                                    <div class="alert alert-info">
                                        <i class="fas fa-info-circle"></i>
                                        Status antrian Anda akan diperbarui otomatis. Harap menunggu...
                                    </div>
                                <?php elseif ($queue_data['status'] == 'called'): ?>
                                    <div class="alert alert-success pulse">
                                        <i class="fas fa-bell"></i>
                                        <strong>ANTRIAN ANDA DIPANGGIL!</strong><br>
                                        Segera menuju shuttle bus.
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-triangle"></i>
                                Nomor antrian tidak ditemukan. Pastikan nomor yang Anda masukkan benar.
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Daftar Antrian Menunggu -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i>
                    <h2>Antrian Saat Ini</h2>
                </div>
                <div class="card-body">
                    <div id="waitingList" class="waiting-list">
                        <!-- Akan diisi via AJAX -->
                        <div class="loading">
                            <i class="fas fa-spinner fa-spin"></i> Memuat data...
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <footer>
            <p>&copy; 2024 Sistem Antrian Shuttle Bus. All rights reserved.</p>
        </footer>
    </div>

    <!-- Modal Notifikasi -->
    <div id="notificationModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <i class="fas fa-bell"></i>
                <h3>ANTRIAN DIPANGGIL!</h3>
            </div>
            <div class="modal-body">
                <div class="notification-number" id="notificationNumber"></div>
                <p>Segera menuju shuttle bus!</p>
            </div>
            <div class="modal-footer">
                <button onclick="closeModal()" class="btn btn-primary">Mengerti</button>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Inisialisasi monitoring jika ada nomor antrian
        <?php if ($queue_number > 0 && $queue_data): ?>
            startMonitoring(<?php echo $queue_number; ?>);
        <?php endif; ?>
    </script>
</body>
</html>