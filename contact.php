<?php
// 1. On démarre la session pour la barre de navigation
session_start(); 

// 2. On inclut les fichiers de configuration et les composants (Header/Nav)
require_once 'config/config.php';
include_once 'includes/header.php';
include_once 'includes/nav.php';
?>

<main class="container">
    <section style="text-align: center; margin-top: 2rem;">
        <h1>Contactez-nous</h1>
        <p>Prenez rendez-vous afin d'acquérir un de nos véhicules chez <strong><?= SITE_NAME ?></strong>.</p>
    </section>

    <div style="display: flex; justify-content: center; margin-top: 3rem;">
        
        <div class="contact-bloc">
            <h3>Nos coordonnées</h3>
            
            <p><strong>Adresse :</strong><br>
            123 Rue de l'Automobile, 45000 Orléans</p>
            
            <p><strong>Téléphone :</strong><br>
            06 01 02 03 04</p>
            
            <p><strong>Email :</strong><br>
            <?= CONTACT_EMAIL ?></p>

        </div>

    </div>
</main>

<?php include_once 'includes/footer.php'; ?>