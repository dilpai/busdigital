<?php
/**
 * ENDPOINT: Panggil antrian (ubah status menjadi 'called')
 */
require_once 'db_connect.php';
require_once 'auth.php';

require_admin();

header('Content-Type: application/json');

$response = ['success' => false, 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if ($id > 0) {
        $query = "UPDATE queue SET status = 'called', called_at = NOW() WHERE id = ? AND status = 'waiting'";
        $stmt = mysqli_prepare($conn, $query);
        mysqli_stmt_bind_param($stmt, "i", $id);
        
        if (mysqli_stmt_execute($stmt)) {
            if (mysqli_stmt_affected_rows($stmt) > 0) {
                $response['success'] = true;
                $response['message'] = 'Antrian berhasil dipanggil';
            } else {
                $response['message'] = 'Antrian sudah dipanggil atau tidak ditemukan';
            }
        } else {
            $response['message'] = 'Gagal memanggil antrian';
        }
        mysqli_stmt_close($stmt);
    } else {
        $response['message'] = 'ID antrian tidak valid';
    }
} else {
    $response['message'] = 'Metode request tidak valid';
}

echo json_encode($response);
?>