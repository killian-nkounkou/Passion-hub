<?php
// 1. Démarrage de la session (obligatoire en haut de page)
session_start();

// 2. Connexion à la base de données
require_once 'includes/db.php';
$pdo = getPDO();

// 3. Récupération d'une petite info dynamique (ex: nombre de véhicules)
// C'est l'aspect "SIO" : montrer que le site communique avec la base
$req = $pdo->query("SELECT COUNT(*) FROM POST");
$nb_vehicules = $req->fetchColumn();

// 4. Inclusion des éléments de structure (UNE SEULE FOIS)
include_once 'includes/header.php';
include_once 'includes/nav.php';
?>

<main>
    <section>
        <h1>Bienvenue chez Full Option</h1>
        
        <?php if (isset($_SESSION['user_nom'])): ?>
            <p>Bonjour <strong><?php echo $_SESSION['user_nom']; ?></strong> ! Content de vous revoir.</p>
        <?php else: ?>
            <p>Découvrez notre sélection exclusive de voitures et camions.</p>
        <?php endif; ?>

        <p>Nous avons actuellement <b><?php echo $nb_vehicules; ?></b> véhicules en stock.</p>
        
        <div>
            <a href="catalog.php">
                <button type="button">Visiter le catalogue</button>
            </a>
        </div>
    </section>

    <hr>

    <section>
        <h2>Pourquoi nous choisir ?</h2>
        <ul>
            <li>Véhicules révisés et garantis</li>
            <li>Large choix de motorisations (Essence, Diesel, Électrique)</li>
            <li>Expertise Full Option depuis 2024</li>
        </ul>
    </section>
</main>

<?php 
// 5. Inclusion du Pied de page
include_once 'includes/footer.php'; 
?>