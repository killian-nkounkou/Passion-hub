<?php
session_start();
require_once 'includes/db.php';
require_once 'config/config.php';


include_once 'includes/header.php';
include_once 'includes/nav.php'; // Ici, la nav affichera "Se déconnecter"
?>

<h2>Tableau de bord (Dashboard)</h2>

<p>Bienvenue dans votre espace privé <strong><?php echo $_SESSION['user_nom']; ?></strong> !</p>

<p>Vous êtes maintenant connecté.</p>



<?php include_once 'includes/footer.php'; ?>