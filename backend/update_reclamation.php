<?php
session_start();
$allowedOrigin = $_SERVER['HTTP_ORIGIN'];
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
include 'db.php'; 

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Utilisateur non connecté.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $reponseTexte = $_POST['reponseTexte'];
    $reponseFichier = isset($_FILES['reponseFichier']) ? $_FILES['reponseFichier'] : null;

    if (empty($reponseTexte) && !$reponseFichier) {
        echo json_encode(['status' => 'error', 'message' => 'Veuillez fournir une réponse (texte ou fichier).']);
        exit();
    }
    $sql = "UPDATE reclamationclient SET reponse_texte = ?, reponse_date = NOW(), reviewed = 1 WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$reponseTexte, $id]);

    if ($reponseFichier) {
        $uploadDir = 'uploads/';
        $fileName = uniqid() . "_" . basename($reponseFichier['name']);
        $filePath = $uploadDir . $fileName;
        
        if (move_uploaded_file($reponseFichier['tmp_name'], $filePath)) {
            $sql = "UPDATE reclamationclient SET reponse_fichier = ? WHERE id = ?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$fileName, $id]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Échec de l\'upload du fichier.']);
            exit();
        }
    }

    echo json_encode(['status' => 'success', 'message' => 'Réclamation mise à jour avec succès.']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Méthode de requête non autorisée.']);
}
?>
