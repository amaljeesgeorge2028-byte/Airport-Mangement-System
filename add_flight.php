<?php
// add_flight.php
header('Content-Type: application/json');
require_once 'config.php';

$flight_no = $_POST['flightNo'] ?? '';
$airline = $_POST['airline'] ?? '';
$status = $_POST['status'] ?? 'Waiting';

if (!$flight_no || !$airline) {
    echo json_encode(['success'=>false, 'message'=>'Missing fields']);
    exit;
}

$sql = "INSERT INTO flights (flight_no, airline, status) VALUES (:f, :a, :s)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
    ':f'=>$flight_no,
    ':a'=>$airline,
    ':s'=>$status,
]);

echo json_encode(['success'=>true, 'message'=>'Flight saved', 'id'=>$pdo->lastInsertId()]);
?>