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
$sql = "SELECT COUNT(*) AS total, 
               SUM(CASE WHEN reponse_texte IS NOT NULL AND reponse_texte != '' THEN 1 ELSE 0 END) AS resolues, 
               SUM(CASE WHEN (reponse_texte IS NULL OR reponse_texte = '') THEN 1 ELSE 0 END) AS enAttente 
        FROM reclamationclient
        WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':email', $_SESSION['email'], PDO::PARAM_STR);

if ($stmt->execute()) {
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    $sqlDetails = "SELECT id, objet_reclamation, 
                          reponse_texte, 
                          reponse_fichier, 
                          (CASE WHEN reponse_texte IS NOT NULL AND reponse_texte != '' THEN 1 ELSE 0 END) AS reviewed 
                   FROM reclamationclient 
                   WHERE email = :email";

    $stmtDetails = $pdo->prepare($sqlDetails);
    $stmtDetails->bindParam(':email', $_SESSION['email'], PDO::PARAM_STR);

    if ($stmtDetails->execute()) {
        $reclamations = $stmtDetails->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode([
            'status' => 'success',
            'data' => [
                'total' => $stats['total'],
                'resolues' => $stats['resolues'],
                'enAttente' => $stats['enAttente'],
                'reclamations' => $reclamations
            ]
        ]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Erreur lors de la récupération des réclamations.']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Erreur lors de la récupération des statistiques.']);
}
?>
