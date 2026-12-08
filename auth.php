<?php
session_start();
require_once 'includes/db.php';
$pdo = getPDO();

$message = "";

// --- PARTIE INSCRIPTION ---
if (isset($_POST['register'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $mdp = $_POST['password'];

    if (strlen($mdp) < 8) {
        $message = "Erreur: Le mot de passe doit contenir au moins 8 caractères.";
    } else {
        // Insertion avec tes colonnes : nom_user, email_user, mdp_user
        $sql = "INSERT INTO USER (nom_user, email_user, mdp_user) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$nom, $email, $mdp])) {
            $message = "Inscription réussie ! Connectez-vous.";
        } else {
            $message = "Erreur lors de l'inscription.";
        }
    }
}

// --- PARTIE CONNEXION ---
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $mdp = $_POST['password'];

    // On cherche l'utilisateur (on garde ta requête qui marche)
    $sql = "SELECT * FROM USER WHERE email_user = ? AND mdp_user = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email, $mdp]);
    $user = $stmt->fetch();

    if ($user) {
        $_SESSION['user_id'] = $user['users_id'];
        $_SESSION['user_nom'] = $user['nom_user'];
        $_SESSION['user_email'] = $user['email_user'];
        header('Location: dashboard.php');
        exit();
    } else {
        $message = "Erreur: Email ou mot de passe incorrect.";
    }
}

include_once 'includes/header.php';
include_once 'includes/nav.php';
?>

<main class="auth-wrapper">
    <div class="auth-carte">
        
        <?php if ($message): ?>
            <p class="message <?= (strpos($message, 'Erreur') !== false) ? 'message-erreur' : 'message-succes' ?>">
                <?= $message ?>
            </p>
        <?php endif; ?>

        <?php if (isset($_GET['action']) && $_GET['action'] == 'inscription'): ?>
            <h2>Inscription</h2>
            <form method="POST">
                <label>Nom complet</label>
                <input type="text" name="nom" required>
                <label>Email professionnel</label>
                <input type="email" name="email" required>
                <label>Mot de passe (8 min)</label>
                <input type="password" name="password" minlength="8" required>
                <button type="submit" name="register">Créer mon compte</button>
            </form>
            <p class="auth-switch">Déjà inscrit ? <a href="auth.php">Se connecter</a></p>

        <?php else: ?>
            <h2>Connexion</h2>
            <form method="POST">
                <label>Email</label>
                <input type="email" name="email" required>
                <label>Mot de passe</label>
                <input type="password" name="password" required>
                <button type="submit" name="login">Se connecter</button>
            </form>
            <p class="auth-switch">Nouveau ? <a href="auth.php?action=inscription">S'inscrire</a></p>
        <?php endif; ?>

    </div>
</main>

<?php include_once 'includes/footer.php'; ?>