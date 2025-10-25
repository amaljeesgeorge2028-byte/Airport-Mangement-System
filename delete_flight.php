<?php
// delete_flight.php
header('Content-Type: application/json');
require_once 'config.php';

$id = $_POST['id'] ?? null;
if (!$id) { echo json_encode(['success'=>false,'message'=>'Missing id']); exit; }

$stmt = $pdo->prepare("DELETE FROM flights WHERE id = :id");
$stmt->execute([':id'=>$id]);
echo json_encode(['success'=>true, 'message'=>'Deleted']);
?>
