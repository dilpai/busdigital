<?php
/**
 * ENDPOINT: Mendapatkan status antrian berdasarkan nomor
 */
require_once 'db_connect.php';

header('Content-Type: application/json');

$response = ['success' => false, 'data' => null];

$number = isset($_GET['number']) ? intval($_GET['number']) : 0;

if ($number > 0) {
    $query = "SELECT * FROM queue WHERE number = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $number);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    
    if ($row = mysqli_fetch_assoc($result)) {
        $response['success'] = true;
        $response['data'] = [
            'id' => $row['id'],
            'number' => $row['number'],
            'name' => $row['name'],
            'destination' => $row['destination'] ?? '',
            'departure_time' => $row['departure_time'] ?? '',
            'status' => $row['status'],
            'created_at' => $row['created_at'],
            'called_at' => $row['called_at']
        ];
    } else {
        $response['message'] = 'Antrian tidak ditemukan';
    }
    mysqli_stmt_close($stmt);
} else {
    $response['message'] = 'Nomor antrian tidak valid';
}

// Tambahkan daftar antrian menunggu
$query_waiting = "SELECT number, name, destination, departure_time, status FROM queue WHERE status = 'waiting' ORDER BY number ASC LIMIT 10";
$result_waiting = mysqli_query($conn, $query_waiting);
$waiting_list = [];

while ($row = mysqli_fetch_assoc($result_waiting)) {
    $waiting_list[] = $row;
}

$response['waiting_list'] = $waiting_list;

echo json_encode($response);
?>