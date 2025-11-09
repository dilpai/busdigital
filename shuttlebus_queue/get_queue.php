<?php
/**
 * ENDPOINT: Mendapatkan daftar antrian (untuk admin)
 */
require_once 'db_connect.php';
require_once 'auth.php';

require_admin();

header('Content-Type: text/html; charset=utf-8');

// Query daftar antrian
$query = "SELECT * FROM queue ORDER BY number ASC";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) > 0) {
    echo '<table class="data-table">';
    echo '<thead>';
    echo '<tr>';
    echo '<th>No. Antrian</th>';
    echo '<th>Nama</th>';
    echo '<th>Telepon</th>';
    echo '<th>Tujuan</th>';
    echo '<th>Waktu Keberangkatan</th>';
    echo '<th>Waktu Ambil</th>';
    echo '<th>Status</th>';
    echo '<th>Aksi</th>';
    echo '</tr>';
    echo '</thead>';
    echo '<tbody>';
    
    while ($row = mysqli_fetch_assoc($result)) {
        $status_class = $row['status'];
        $status_text = [
            'waiting' => 'Menunggu',
            'called' => 'Dipanggil',
            'done' => 'Selesai'
        ];
        
        echo '<tr data-id="' . $row['id'] . '" data-status="' . $row['status'] . '">';
        echo '<td><strong>' . str_pad($row['number'], 3, '0', STR_PAD_LEFT) . '</strong></td>';
        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
        echo '<td>' . ($row['phone'] ? htmlspecialchars($row['phone']) : '-') . '</td>';
        echo '<td>' . (!empty($row['destination']) ? htmlspecialchars($row['destination']) : '-') . '</td>';
        echo '<td>' . (!empty($row['departure_time']) ? date('H:i', strtotime($row['departure_time'])) . ' WIB' : '-') . '</td>';
        echo '<td>' . date('H:i', strtotime($row['created_at'])) . '</td>';
        echo '<td><span class="badge badge-' . $status_class . '">' . $status_text[$row['status']] . '</span></td>';
        echo '<td>';
        
        if ($row['status'] == 'waiting') {
            echo '<button onclick="callQueue(' . $row['id'] . ', ' . $row['number'] . ')" class="btn btn-sm btn-success">';
            echo '<i class="fas fa-phone"></i> Panggil';
            echo '</button>';
        } elseif ($row['status'] == 'called') {
            echo '<button onclick="markDone(' . $row['id'] . ')" class="btn btn-sm btn-info">';
            echo '<i class="fas fa-check"></i> Selesai';
            echo '</button>';
        } else {
            echo '<span class="text-muted">Selesai</span>';
        }
        
        echo '</td>';
        echo '</tr>';
    }
    
    echo '</tbody>';
    echo '</table>';
} else {
    echo '<div class="empty-state">';
    echo '<i class="fas fa-inbox"></i>';
    echo '<p>Tidak ada antrian saat ini</p>';
    echo '</div>';
}
?>  