<?php
session_start();
session_destroy(); // On détruit le badge
header('Location: index.php'); // Retour à l'accueil
exit();