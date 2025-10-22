<?php
session_start();
$allowedOrigin = $_SERVER['HTTP_ORIGIN'];
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
include 'db.php';
if (!isset($_SESSION['email']) || !isset($_SESSION['username'])) {
    echo json_encode(['status' => 'error', 'message' => 'Accès non autorisé.']);
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reclamationId = $_POST['id'];
    $reponseTexte = trim($_POST['reponseTexte']);
    $reponseFichier = null;
    if (isset($_FILES['reponseFichier']) && $_FILES['reponseFichier']['error'] === 0) {
        $allowedTypes = ['image/jpeg', 'image/png', 'application/pdf'];
        $maxFileSize = 2 * 1024 * 1024;
        if (!in_array($_FILES['reponseFichier']['type'], $allowedTypes)) {
            echo json_encode(['status' => 'error', 'message' => 'Type de fichier non autorisé.']);
            exit();
        }
        if ($_FILES['reponseFichier']['size'] > $maxFileSize) {
            echo json_encode(['status' => 'error', 'message' => 'Le fichier est trop volumineux.']);
            exit();
        }
        $targetDir = "uploads/responses/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $fileName = uniqid() . "_" . basename($_FILES["reponseFichier"]["name"]);
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($_FILES["reponseFichier"]["tmp_name"], $targetFile)) {
            $reponseFichier = $fileName;
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Erreur lors du téléchargement du fichier.']);
            exit();
        }
    }
    $sql = "UPDATE reclamationclient 
            SET reponse_texte = :reponseTexte, reponse_fichier = :reponseFichier, reponse_date = NOW(), reviewed = 1
            WHERE id = :id";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':reponseTexte', $reponseTexte);
    $stmt->bindParam(':reponseFichier', $reponseFichier);
    $stmt->bindParam(':id', $reclamationId);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Réponse soumise avec succès.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erreur lors de la soumission de la réponse.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Méthode HTTP non autorisée.']);
}
?>
