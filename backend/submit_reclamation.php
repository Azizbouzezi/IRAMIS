<?php
session_start();
$allowedOrigin = $_SERVER['HTTP_ORIGIN']; 
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
if (!isset($_SESSION['email']) || !isset($_SESSION['username']))  {
    echo json_encode(['status' => 'error', 'message' => 'Vous devez être connecté pour soumettre une réclamation.']);
    exit();
}
include 'db.php'; 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_SESSION['username'];
    $email = $_SESSION['email'];
    $objet = trim($_POST['objet']);
    $description = trim($_POST['description']);
    $fichier = null;
    if (isset($_FILES['fichier']) && $_FILES['fichier']['error'] == 0) {
        $targetDir = "uploads/";
        $fileName = basename($_FILES["fichier"]["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES["fichier"]["tmp_name"], $targetFile);
        $fichier = $fileName;  
    }
    $sql = "INSERT INTO reclamationclient (username, email, objet_reclamation, description, fichier) 
            VALUES (:username, :email, :objet, :description, :fichier)";
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':username', $username);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':objet', $objet);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':fichier', $fichier);
    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Votre réclamation a été soumise avec succès.']);
    } else {
        // error_log("SQL Error: " . implode(", ", $stmt->errorInfo()));
        echo json_encode(['status' => 'error', 'message' => 'Une erreur est survenue lors de la soumission de la réclamation.']);
    }
}
?>
