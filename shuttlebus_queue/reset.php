<?php
/**
 * ENDPOINT: Reset semua antrian (hapus semua data)
 */
require_once 'db_connect.php';
require_once 'auth.php';

require_admin();

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Konfirmasi token (opsional untuk keamanan)
    $confirm = isset($_POST['confirm']) ? $_POST['confirm'] : '';
    
    if ($confirm === 'RESET') {
        $query = "DELETE FROM queue";
        
        if (mysqli_query($conn, $query)) {
            // Reset auto increment
            $query_reset = "ALTER TABLE queue AUTO_INCREMENT = 1";
            mysqli_query($conn, $query_reset);
            
            $response['success'] = true;
            $response['message'] = 'Semua antrian berhasil direset';
        } else {
            $response['message'] = 'Gagal mereset antrian';
        }
    } else {
        $response['message'] = 'Konfirmasi tidak valid';
    }
} else {
    $response['message'] = 'Metode request tidak valid';
}

echo json_encode($response);
?>