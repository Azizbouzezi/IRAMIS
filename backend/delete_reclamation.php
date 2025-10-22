<?php
session_start();
include 'db.php'; 
header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');
$input = json_decode(file_get_contents('php://input'), true);
$id = $input['id'] ?? null;

if ($id) {
    try {
        $stmt = $pdo->prepare("DELETE FROM reclamationclient WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            echo json_encode(["status" => "success", "message" => "Réclamation supprimée avec succès."]);
        } else {
            echo json_encode(["status" => "error", "message" => "Échec de la suppression de la réclamation."]);
        }
    } catch (Exception $e) {
        echo json_encode(["status" => "error", "message" => "Erreur de la base de données: " . $e->getMessage()]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "ID invalide."]);
}
?>
