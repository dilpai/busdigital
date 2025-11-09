<?php
/**
 * HALAMAN ADMIN - KELOLA ANTRIAN
 */
require_once 'db_connect.php';
require_once 'auth.php';

require_admin();

$stats = [
    'waiting' => 0,
    'called' => 0,
    'total' => 0
];

// Hitung statistik
$query = "SELECT status, COUNT(*) as count FROM queue GROUP BY status";
$result = mysqli_query($conn, $query);
while ($row = mysqli_fetch_assoc($result)) {
    $stats[$row['status']] = $row['count'];
    $stats['total'] += $row['count'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Shuttle Bus</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <header>
            <div class="logo">
                <i class="fas fa-bus"></i>
                <h1>Antrian Shuttle Bus - Admin</h1>
            </div>
            <nav>
                <a href="index.php">Ambil Nomor</a>
                <a href="status.php">Status Antrian</a>
                <a href="admin.php" class="active">Admin</a>
                <a href="logout.php" class="btn btn-sm" style="margin-left:12px;"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </nav>
        </header>

        <main class="content admin-panel">
            <!-- Statistik -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon waiting">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="statWaiting"><?php echo $stats['waiting']; ?></h3>
                        <p>Menunggu</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon called">
                        <i class="fas fa-bell"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="statCalled"><?php echo $stats['called']; ?></h3>
                        <p>Dipanggil</p>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon total">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3 id="statTotal"><?php echo $stats['total']; ?></h3>
                        <p>Total Hari Ini</p>
                    </div>
                </div>
            </div>

            <!-- Control Panel -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-cogs"></i>
                    <h2>Kontrol Panel</h2>
                </div>
                <div class="card-body">
                    <div class="button-group">
                        <button onclick="refreshQueue()" class="btn btn-primary">
                            <i class="fas fa-sync"></i> Refresh Data
                        </button>
                        <button onclick="resetQueue()" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Reset Semua Antrian
                        </button>
                    </div>
                </div>
            </div>

            <!-- Daftar Antrian -->
            <div class="card">
                <div class="card-header">
                    <i class="fas fa-list"></i>
                    <h2>Daftar Antrian</h2>
                </div>
                <div class="card-body">
                    <div id="queueTable" class="table-responsive">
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

    <script src="assets/js/admin.js"></script>
</body>
</html>