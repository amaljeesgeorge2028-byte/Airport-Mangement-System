<?php
session_start();
header("Content-Type: application/json");
require_once "config.php";

$data = json_decode(file_get_contents("php://input"), true);
$username = $data["username"] ?? "";
$password = $data["password"] ?? "";

if (!$username || !$password) {
    echo json_encode(["success"=>false, "message"=>"Missing username or password"]);
    exit;
}

$sql = "SELECT * FROM users WHERE username = :u";
$stmt = $pdo->prepare($sql);
$stmt->execute([":u"=>$username]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    echo json_encode(["success"=>false, "message"=>"Invalid username"]);
    exit;
}

if (hash("sha256", $password) === $user["password_hash"]) {
    $_SESSION["username"] = $username; // ✅ store login session
    echo json_encode(["success"=>true, "message"=>"Login successful"]);
} else {
    echo json_encode(["success"=>false, "message"=>"Invalid password"]);
}
?>