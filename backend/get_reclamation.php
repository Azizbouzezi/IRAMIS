<?php
session_start();
$allowedOrigin = $_SERVER['HTTP_ORIGIN'];
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
include 'db.php';
if (!isset($_SESSION['email']) || !isset($_SESSION['username'])) {
    echo json_encode(['status' => 'error', 'message' => 'Accès non autorisé.']);
    exit();
}
$sql = "SELECT id, username, email, objet_reclamation, description, fichier, reviewed FROM reclamationclient";
$stmt = $pdo->prepare($sql);
if ($stmt->execute()) {
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode(['status' => 'success', 'data' => $data]);
} else {
    error_log("SQL Error: " . implode(", ", $stmt->errorInfo()));
    echo json_encode(['status' => 'error', 'message' => 'Erreur lors de la récupération des données.']);
}
?>
