<?php
session_start();

// Sécurité Admin
if (!isset($_SESSION['user_email']) || $_SESSION['user_email'] !== 'admin@fulloption.com') {
    header('Location: auth.php');
    exit();
}

include_once 'includes/header.php';
include_once 'includes/nav.php';
?>

<div class="upload-page">
    <div class="upload-topbar">
        <div class="bienvenue">
            <div class="bienvenue-icone">A</div>
            <span>Bienvenue, <?= $_SESSION['user_nom'] ?></span>
        </div>
    </div>

    <main style="background: transparent; max-width: 1200px;">
        <h2 style="margin-bottom: 20px; color: white;">AJOUTER UN VÉHICULE</h2>
        
        <form action="traitement_post.php" method="POST" enctype="multipart/form-data" class="upload-layout">
            
            <div class="upload-champs">
                <label>Modèle du véhicule</label>
                <input type="text" name="nom_post" required>

                <div style="display: flex; gap: 10px;">
                    <div style="flex: 1;">
                        <label>Prix (€)</label>
                        <input type="number" name="prix_post" min="0" required>
                    </div>
                    <div style="flex: 1;">
                        <label>Année</label>
                        <input type="number" name="annee_post" min="1900" max="2026" required>
                    </div>
                </div>

                <label>Kilométrage</label>
                <input type="number" name="kilometrage_post" min="0" required>

                <label>Énergie</label>
                <select name="energie_post" required>
                    <option value="Essence">Essence</option>
                    <option value="Diesel">Diesel</option>
                    <option value="Électrique">Électrique</option>
                    <option value="Hybride">Hybride</option>
                </select>

                <label>Catégorie</label>
                <select name="id_categorie" required>
                    <option value="1">Voiture</option>
                    <option value="2">Camion</option>
                </select>
            </div>

            <div class="upload-droite">
                <label>Photo du véhicule</label>
                <label class="zone-image">
                    <div class="zone-image-icone">+</div>
                    <div class="zone-image-texte">Cliquez pour ajouter une photo</div>
                    <input type="file" name="image_post" accept="image/*" required>
                </label>

                <button type="submit" class="btn-publier">
                     PUBLIER L'ANNONCE
                </button>
            </div>

        </form>
    </main>
</div>

<?php include_once 'includes/footer.php'; ?>