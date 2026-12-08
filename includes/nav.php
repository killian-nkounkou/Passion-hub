<nav>
<ul>
    <li><a href="index.php">Accueil</a></li>
    <li><a href="catalog.php">Catalogue</a></li>
   <!-- <li><a href="dashboard.php">Mon Dashboard</a></li>-->
    <li><a href="contact.php">Contact</a></li>


    
    <?php if (isset($_SESSION['user_id'])): ?>
        <li><a href="logout.php">Déconnexion</a></li>
    <?php else: ?>
        <li><a href="auth.php">Connexion</a></li>
    <?php endif; ?>

    
</ul>
</nav>