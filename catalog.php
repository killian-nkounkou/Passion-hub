<?php
session_start();
require_once 'includes/db.php';
$pdo = getPDO();

$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$erreur_update = '';

// --- SUPPRESSION ---
if (isset($_GET['delete_id'])) {
    $stmt = $pdo->prepare("DELETE FROM POST WHERE posts_id = ?");
    $stmt->execute([$_GET['delete_id']]);
    header("Location: catalog.php");
    exit();
}

// --- MODIFICATION ---
if (isset($_POST['update_post'])) {
    try {
        // Détecte les colonnes réellement présentes dans la table
        $colonnes_table = $pdo->query("SHOW COLUMNS FROM POST")->fetchAll(PDO::FETCH_COLUMN);

        $set     = [];
        $valeurs = [];

        // Champs toujours présents
        $set[] = "nom_post=?";     $valeurs[] = $_POST['nom']     ?? '';
        $set[] = "prix_post=?";    $valeurs[] = $_POST['prix']    ?? 0;
        $set[] = "annee_post=?";   $valeurs[] = $_POST['annee']   ?? 0;
        $set[] = "energie_post=?"; $valeurs[] = $_POST['energie'] ?? '';

        // Champs optionnels selon ce qui existe en BDD
        if (in_array('kilometrage_post', $colonnes_table)) {
            $set[] = "kilometrage_post=?";
            $valeurs[] = $_POST['kilometrage'] ?? 0;
        }
        if (in_array('id_categorie', $colonnes_table)) {
            $set[] = "id_categorie=?";
            $valeurs[] = $_POST['categorie'] ?? 1;
        }

        $valeurs[] = $_POST['id'];
        $sql = "UPDATE POST SET " . implode(', ', $set) . " WHERE posts_id=?";
        $pdo->prepare($sql)->execute($valeurs);

        header("Location: catalog.php");
        exit();

    } catch (Exception $e) {
        $erreur_update = "Erreur : " . $e->getMessage();
    }
}

// --- RÉCUPÉRATION ---
$posts = $pdo->query("SELECT * FROM POST ORDER BY posts_id DESC")->fetchAll(PDO::FETCH_ASSOC);

include_once 'includes/header.php';
include_once 'includes/nav.php';
?>

<main>

  <?php if ($erreur_update): ?>
    <div class="message message-erreur"><?php echo htmlspecialchars($erreur_update); ?></div>
  <?php endif; ?>

  <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.5rem;">
    <h1>Catalogue des véhicules</h1>
    <?php if (isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'admin@fulloption.com'): ?>
      <a href="upload.php" class="btn-or">+ Ajouter un véhicule</a>
    <?php endif; ?>
  </div>

  <div class="grille-vehicules">

    <?php foreach ($posts as $post): ?>
      <div class="carte-vehicule">

        <img src="uploads/images/<?php echo htmlspecialchars($post['image_post']); ?>"
             alt="<?php echo htmlspecialchars($post['nom_post']); ?>">

        <div class="carte-vehicule-corps">

          <?php if (isset($_GET['edit_id']) && $_GET['edit_id'] == $post['posts_id']): ?>

            <form method="POST">
              <input type="hidden" name="id" value="<?php echo $post['posts_id']; ?>">
              <div>
                <label>Nom du véhicule</label>
                <input type="text" name="nom" value="<?php echo htmlspecialchars($post['nom_post']); ?>" required>
              </div>
              <div>
                <label>Prix (€)</label>
                <input type="number" name="prix" value="<?php echo $post['prix_post']; ?>" required>
              </div>
              <div>
                <label>Année</label>
                <input type="number" name="annee" value="<?php echo $post['annee_post']; ?>" required>
              </div>
              <div>
                <label>Kilométrage</label>
                <input type="number" name="kilometrage" value="<?php echo $post['kilometrage_post'] ?? ''; ?>">
              </div>
              <div>
                <label>Énergie</label>
                <select name="energie">
                  <?php foreach (['Essence','Diesel','Électrique','Hybride'] as $opt): ?>
                    <option value="<?php echo $opt; ?>" <?php echo ($post['energie_post'] === $opt) ? 'selected' : ''; ?>>
                      <?php echo $opt; ?>
                    </option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div>
                <label>Catégorie</label>
                <select name="categorie">
                  <option value="1" <?php echo (($post['id_categorie'] ?? 1) == 1) ? 'selected' : ''; ?>>Voiture</option>
                  <option value="2" <?php echo (($post['id_categorie'] ?? 1) == 2) ? 'selected' : ''; ?>>Camion</option>
                </select>
              </div>
              <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
                <button type="submit" name="update_post" class="btn-or" style="flex:1;">Enregistrer</button>
                <a href="catalog.php" class="btn" style="flex:1; text-align:center;">Annuler</a>
              </div>
            </form>

          <?php else: ?>

            <h3><?php echo htmlspecialchars($post['nom_post']); ?></h3>
            <div class="prix"><?php echo number_format($post['prix_post'], 0, ',', ' '); ?> €</div>
            <div class="meta">
              <?php echo $post['annee_post']; ?>
              &nbsp;·&nbsp;
              <?php
                $e   = strtolower($post['energie_post']);
                $cls = ['essence'=>'pill-essence','diesel'=>'pill-diesel','électrique'=>'pill-electrique','hybride'=>'pill-hybride'][$e] ?? '';
              ?>
              <span class="pill <?php echo $cls; ?>"><?php echo htmlspecialchars($post['energie_post']); ?></span>
            </div>

            <?php if (isset($_SESSION['user_email']) && $_SESSION['user_email'] === 'admin@fulloption.com'): ?>
              <div class="actions">
                <a href="catalog.php?edit_id=<?php echo $post['posts_id']; ?>">✏ Modifier</a>
                <a href="catalog.php?delete_id=<?php echo $post['posts_id']; ?>"
                   style="color:#AA2222;"
                   onclick="return confirm('Supprimer ce véhicule ?');">✕ Supprimer</a>
              </div>
            <?php endif; ?>

          <?php endif; ?>

        </div>
      </div>
    <?php endforeach; ?>

  </div>

</main>

<?php include_once 'includes/footer.php'; ?>