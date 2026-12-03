<?php

$racine = '../';
require_once '../includes/init.php';
require_once '../modeles/produits.php';

exigerAdmin('../');

$id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
$modeEdition = $id > 0;
$produitExistant = $modeEdition ? trouverProduitParId($pdo, $id) : null;

if ($modeEdition && $produitExistant === null) {
    definirFlash('erreur', 'Produit introuvable.');
    header('Location: produits.php');
    exit;
}

$nom = $produitExistant['nom'] ?? '';
$categorie = $produitExistant['categorie'] ?? 'Informatique';
$description = $produitExistant['description'] ?? '';
$prix = isset($produitExistant['prix']) ? (string) $produitExistant['prix'] : '';
$stock = isset($produitExistant['stock']) ? (string) $produitExistant['stock'] : '10';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        $erreurs[] = 'Jeton de securite invalide. Veuillez reessayer.';
    } else {
        $nom = trim($_POST['nom'] ?? '');
        $categorie = trim($_POST['categorie'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $prixBrut = str_replace(',', '.', trim($_POST['prix'] ?? ''));
        $stockBrut = trim($_POST['stock'] ?? '');

        if (mb_strlen($nom, 'UTF-8') < 2) {
            $erreurs[] = 'Le nom du produit doit contenir au moins 2 caracteres.';
        }

        if ($categorie === '') {
            $erreurs[] = 'La categorie est obligatoire.';
        }

        if ($description === '') {
            $erreurs[] = 'La description est obligatoire.';
        }

        if (!is_numeric($prixBrut) || (float) $prixBrut <= 0) {
            $erreurs[] = 'Le prix doit etre un nombre strictement positif.';
        }

        if (!ctype_digit($stockBrut)) {
            $erreurs[] = 'Le stock doit etre un entier positif ou nul.';
        }

        $prix = $prixBrut;
        $stock = $stockBrut;

        if (empty($erreurs)) {
            $donnees = [
                'nom' => $nom,
                'categorie' => $categorie,
                'description' => $description,
                'prix' => round((float) $prixBrut, 2),
                'stock' => (int) $stockBrut,
            ];

            if ($modeEdition) {
                modifierProduit($pdo, $id, $donnees);
                definirFlash('succes', 'Le produit a ete mis à jour.');
            } else {
                ajouterProduit($pdo, $donnees);
                definirFlash('succes', 'Le produit a ete ajoute au catalogue.');
            }

            header('Location: produits.php');
            exit;
        }
    }
}

$titrePage = $modeEdition ? 'Modifier un produit' : 'Ajouter un produit';
require_once '../includes/header.php';
?>

<p class="fil-ariane">
    <a href="produits.php">Administration</a> / <span><?= e($titrePage) ?></span>
</p>

<div class="carte-formulaire carte-formulaire-large">
    <h1><?= e($titrePage) ?></h1>

    <?php if ($modeEdition && $produitExistant !== null): ?>
        <p class="carte-slug">Slug actuel : <code><?= e($produitExistant['slug']) ?></code> (recalcule automatiquement a partir du nom)</p>
    <?php else: ?>
        <p class="texte-secondaire">Le slug du produit sera genere automatiquement a partir de son nom.</p>
    <?php endif; ?>

    <?php if (!empty($erreurs)): ?>
        <div class="alerte alerte-erreur">
            <?php foreach ($erreurs as $erreur): ?>
                <p><?= e($erreur) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="produit_form.php<?= $modeEdition ? '?id=' . (int) $id : '' ?>" method="post" class="formulaire">
        <?= champCsrf() ?>
        <?php if ($modeEdition): ?>
            <input type="hidden" name="id" value="<?= (int) $id ?>">
        <?php endif; ?>

        <div class="groupe-champ">
            <label for="nom">Nom du produit</label>
            <input type="text" id="nom" name="nom" value="<?= e($nom) ?>" required class="champ-texte">
        </div>

        <div class="grille-deux-colonnes">
            <div class="groupe-champ">
                <label for="categorie">Categorie</label>
                <input type="text" id="categorie" name="categorie" value="<?= e($categorie) ?>" required class="champ-texte">
            </div>

            <div class="groupe-champ">
                <label for="prix">Prix (MAD)</label>
                <input type="number" id="prix" name="prix" value="<?= e($prix) ?>" step="0.01" min="0.01" required class="champ-texte">
            </div>
        </div>

        <div class="groupe-champ">
            <label for="stock">Stock disponible</label>
            <input type="number" id="stock" name="stock" value="<?= e($stock) ?>" min="0" required class="champ-texte">
        </div>

        <div class="groupe-champ">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" required class="champ-texte"><?= e($description) ?></textarea>
        </div>

        <div class="actions-formulaire">
            <button type="submit" class="bouton"><?= $modeEdition ? 'Enregistrer les modifications' : 'Ajouter le produit' ?></button>
            <a href="produits.php" class="bouton bouton-secondaire">Annuler</a>
        </div>
    </form>
</div>

<?php require_once '../includes/footer.php'; ?>
