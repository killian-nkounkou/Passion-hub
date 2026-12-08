<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
require_once 'includes/db.php';

// Sécurité : Seul l'admin passe
if (!isset($_SESSION['user_email']) || $_SESSION['user_email'] !== 'admin@fulloption.com') {
    die("Accès non autorisé.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $target_dir = "uploads/images/";
    if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }

    $image_name = time() . "_" . basename($_FILES["image_post"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["image_post"]["tmp_name"], $target_file)) {
        try {
            $pdo = getPDO();
            // Requête complète avec les colonnes vérifiées
            $sql = "INSERT INTO POST (nom_post, prix_post, annee_post, kilometrage_post, image_post, users_id, categories_id, energie_post) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $_POST['nom_post'],
                $_POST['prix_post'],
                $_POST['annee_post'],
                $_POST['kilometrage_post'],
                $image_name,
                $_SESSION['user_id'], 
                $_POST['id_categorie'],
                $_POST['energie_post']
            ]);

            header('Location: catalog.php?success=1');
            exit();
        } catch (PDOException $e) {
            die("ERREUR SQL : " . $e->getMessage());
        }
    } else {
        die("ERREUR : Droits d'écriture refusés sur le dossier uploads/images/. Faites un chmod 777 via FileZilla.");
    }
}