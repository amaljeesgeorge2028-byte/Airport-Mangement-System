<?php
// update_flight.php
header('Content-Type: application/json');
require_once 'config.php';

$id = $_POST['id'] ?? null;
$status = $_POST['status'] ?? null;

if (!$id || !$status) {
    echo json_encode(['success'=>false,'message'=>'Missing id or status']);
    exit;
}

$sql = "UPDATE flights SET status = :s WHERE id = :id";
$stmt = $pdo->prepare($sql);
$stmt->execute([':s'=>$status, ':id'=>$id]);

echo json_encode(['success'=>true, 'message'=>'Updated']);
?>