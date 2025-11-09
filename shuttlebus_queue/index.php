<?php
/**
 * HALAMAN UTAMA - USER AMBIL NOMOR ANTRIAN
 */
require_once 'db_connect.php';
require_once 'auth.php';

$message = '';
$queue_number = '';
$show_result = false;

// Proses form submit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = clean_input($_POST['name']);
    $phone = isset($_POST['phone']) ? clean_input($_POST['phone']) : '';
    $destination = isset($_POST['destination']) ? clean_input($_POST['destination']) : '';
    
    if (!empty($name)) {
        // Dapatkan nomor antrian terakhir
        $last_number = get_last_queue_number();
        $new_number = $last_number + 1;
        
        // Insert ke database
        $query = "INSERT INTO queue (number, name, phone, destination, status) VALUES (?, ?, ?, ?, 'waiting')";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "isss", $new_number, $name, $phone, $destination);
        
        if (mysqli_stmt_execute($stmt)) {
            $queue_number = $new_number;
            $show_result = true;
            $message = "Nomor antrian berhasil diambil!";
        } else {
            $message = "Gagal mengambil nomor antrian. Silakan coba lagi.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $message = "Nama harus diisi!";
    }
}

$waiting_count = get_waiting_count();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ambil Nomor Antrian - Shuttle Bus</title>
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
                <a href="index.php" class="active">Ambil Nomor</a>
                <a href="status.php">Status Antrian</a>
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
            <?php if ($show_result): ?>
                <!-- Tampilan Nomor Antrian -->
                <div class="result-box">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2>Nomor Antrian Anda</h2>
                    <div class="queue-number-display">
                        <?php echo str_pad($queue_number, 3, '0', STR_PAD_LEFT); ?>
                    </div>
                    <p class="result-message">
                        Simpan nomor ini untuk memantau status antrian Anda
                    </p>
                    <?php
                    // Ambil data destination untuk ditampilkan
                    if ($queue_number > 0) {
                        $query_dest = "SELECT destination FROM queue WHERE number = ?";
                        $stmt_dest = mysqli_prepare($conn, $query_dest);
                        mysqli_stmt_bind_param($stmt_dest, "i", $queue_number);
                        mysqli_stmt_execute($stmt_dest);
                        $result_dest = mysqli_stmt_get_result($stmt_dest);
                        $row_dest = mysqli_fetch_assoc($result_dest);
                        mysqli_stmt_close($stmt_dest);
                        if ($row_dest && !empty($row_dest['destination'])) {
                            echo '<p style="margin-top: 15px; font-size: 16px;"><i class="fas fa-map-marker-alt"></i> Tujuan: <strong>' . htmlspecialchars($row_dest['destination']) . '</strong></p>';
                        }
                    }
                    ?>
                    <div class="button-group">
                        <a href="status.php?number=<?php echo $queue_number; ?>" class="btn btn-primary">
                            <i class="fas fa-search"></i> Cek Status
                        </a>
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-plus"></i> Ambil Lagi
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Form Ambil Nomor -->
                <div class="card">
                    <div class="card-header">
                        <i class="fas fa-ticket-alt"></i>
                        <h2>Ambil Nomor Antrian</h2>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($message) && !$show_result): ?>
                            <div class="alert alert-<?php echo strpos($message, 'berhasil') !== false ? 'success' : 'danger'; ?>">
                                <?php echo $message; ?>
                            </div>
                        <?php endif; ?>

                        <div class="info-box">
                            <i class="fas fa-info-circle"></i>
                            Saat ini ada <strong><?php echo $waiting_count; ?></strong> antrian yang menunggu
                        </div>

                        <form method="POST" action="" class="queue-form">
                            <div class="form-group">
                                <label for="name">
                                    <i class="fas fa-user"></i> Nama Lengkap *
                                </label>
                                <input type="text" id="name" name="name" required 
                                       placeholder="Masukkan nama Anda" class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="phone">
                                    <i class="fas fa-phone"></i> Nomor Telepon (Opsional)
                                </label>
                                <input type="tel" id="phone" name="phone" 
                                       placeholder="08xx-xxxx-xxxx" class="form-control">
                            </div>

                            <div class="form-group">
                                <label for="destination">
                                    <i class="fas fa-map-marker-alt"></i> Tujuan Bus <span style="color: red;">*</span>
                                </label>
                                <select id="destination" class="form-control">
                                    <option value="">-- Pilih Tujuan --</option>
                                    <option value="Bandara Soekarno-Hatta">Bandara Soekarno-Hatta</option>
                                    <option value="Bandara Halim Perdanakusuma">Bandara Halim Perdanakusuma</option>
                                    <option value="Stasiun Gambir">Stasiun Gambir</option>
                                    <option value="Stasiun Pasar Senen">Stasiun Pasar Senen</option>
                                    <option value="Stasiun Jakarta Kota">Stasiun Jakarta Kota</option>
                                    <option value="Pelabuhan Tanjung Priok">Pelabuhan Tanjung Priok</option>
                                    <option value="Kota Tua">Kota Tua</option>
                                    <option value="Monas">Monas</option>
                                    <option value="Lainnya">Lainnya</option>
                                </select>
                                <input type="text" id="destination_custom" 
                                       placeholder="Masukkan tujuan lainnya" 
                                       class="form-control" style="margin-top: 8px; display: none;">
                                <input type="hidden" id="destination_final" name="destination">
                            </div>

                            <button type="submit" class="btn btn-primary btn-large">
                                <i class="fas fa-hand-pointer"></i> Ambil Nomor Antrian
                            </button>
                        </form>

                        <script>
                            const destinationSelect = document.getElementById('destination');
                            const customInput = document.getElementById('destination_custom');
                            const destinationFinal = document.getElementById('destination_final');
                            
                            // Tampilkan input custom jika "Lainnya" dipilih
                            destinationSelect.addEventListener('change', function() {
                                if (this.value === 'Lainnya') {
                                    customInput.style.display = 'block';
                                    customInput.value = '';
                                    destinationFinal.value = '';
                                } else {
                                    customInput.style.display = 'none';
                                    customInput.value = '';
                                    destinationFinal.value = this.value;
                                }
                            });
                            
                            // Update hidden input saat custom input diisi
                            customInput.addEventListener('input', function() {
                                if (destinationSelect.value === 'Lainnya') {
                                    destinationFinal.value = this.value.trim();
                                }
                            });

                            // Validasi sebelum submit
                            document.querySelector('.queue-form').addEventListener('submit', function(e) {
                                if (destinationSelect.value === '') {
                                    e.preventDefault();
                                    alert('Mohon pilih tujuan bus');
                                    destinationSelect.focus();
                                    return false;
                                } else if (destinationSelect.value === 'Lainnya') {
                                    if (customInput.value.trim() === '') {
                                        e.preventDefault();
                                        alert('Mohon masukkan tujuan bus');
                                        customInput.focus();
                                        return false;
                                    }
                                    destinationFinal.value = customInput.value.trim();
                                } else {
                                    destinationFinal.value = destinationSelect.value;
                                }
                                
                                // Pastikan destination_final memiliki nilai
                                if (!destinationFinal.value) {
                                    e.preventDefault();
                                    alert('Mohon pilih atau masukkan tujuan bus');
                                    return false;
                                }
                            });
                        </script>
                    </div>
                </div>
            <?php endif; ?>
        </main>

        <footer>
            <p>&copy; 2024 Sistem Antrian Shuttle Bus. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>