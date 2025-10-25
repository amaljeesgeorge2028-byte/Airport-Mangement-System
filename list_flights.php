<?php
// api/list_flights.php
header('Content-Type: application/json');
require_once '../config.php'; // if this file is inside api folder, adjust path
// or if you keep at root, change require

// allow CORS for development (optional)
// header("Access-Control-Allow-Origin: *");

$stmt = $pdo->query("SELECT id, flight_no, airline, status, created_at FROM flights ORDER BY created_at DESC");
$flights = $stmt->fetchAll();
echo json_encode(['success'=>true, 'flights'=>$flights]);
?>