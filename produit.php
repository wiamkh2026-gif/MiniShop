<?php

$racine = '';
require_once 'includes/init.php';
require_once 'modeles/produits.php';

$id = (int) ($_GET['id'] ?? 0);
$produit = $id > 0 ? trouverProduitParId($pdo, $id) : null;

if ($produit !== null) {
    ajouterProduitRecent((int) $produit['id']);
}

$idsRecents = obtenirIdsRecents();
$produitsRecents = trouverProduitsParIds($pdo, $idsRecents);

$titrePage = $produit !== null ? $produit['nom'] : 'Produit introuvable';
require_once 'includes/header.php';
?>

<p class="fil-ariane">
    <a href="index.php">Catalogue</a> / <span><?= $produit !== null ? e($produit['nom']) : 'Introuvable' ?></span>
</p>

<?php if ($produit === null): ?>
    <div class="etat-vide">
        <h1>Produit introuvable</h1>
        <p>Le produit demande n'existe pas ou a ete retire du catalogue.</p>
        <a href="index.php" class="bouton">Retour au catalogue</a>
    </div>
<?php else: ?>
    <article class="fiche-produit">
        <div class="fiche-entete">
            <span class="badge-categorie"><?= e($produit['categorie']) ?></span>
            <?php if ((int) $produit['stock'] > 0): ?>
                <span class="statut-stock disponible">En stock (<?= (int) $produit['stock'] ?> unités)</span>
            <?php else: ?>
                <span class="statut-stock rupture">Rupture de stock</span>
            <?php endif; ?>
        </div>

        <h1><?= e($produit['nom']) ?></h1>
        <p class="carte-slug">Slug : <?= e($produit['slug']) ?></p>

        <p class="fiche-description"><?= nl2br(e($produit['description'])) ?></p>

        <div class="fiche-achat">
            <div class="prix-grand"><?= e(formaterPrix($produit['prix'])) ?></div>

            <?php if ((int) $produit['stock'] > 0): ?>
                <form action="panier.php" method="post" class="formulaire-ajout-panier">
                    <?= champCsrf() ?>
                    <input type="hidden" name="action" value="ajouter">
                    <input type="hidden" name="produit_id" value="<?= (int) $produit['id'] ?>">

                    <label for="quantite">Quantite</label>
                    <input
                        type="number"
                        id="quantite"
                        name="quantite"
                        value="1"
                        min="1"
                        max="<?= (int) $produit['stock'] ?>"
                        class="champ-nombre"
                    >
                    <button type="submit" class="bouton">Ajouter au panier</button>
                </form>
            <?php else: ?>
                <p class="texte-secondaire">Ce produit est momentanément indisponible.</p>
            <?php endif; ?>
        </div>
    </article>
<?php endif; ?>

<?php if (!empty($produitsRecents)): ?>
    <section class="section-recents">
        <div class="entete-section">
            <h2>Consultés récemment</h2>
            <a href="index.php?effacer_recents=1" class="lien-discret">Effacer l'historique</a>
        </div>

        <div class="grille-recents">
            <?php foreach ($produitsRecents as $recent): ?>
                <a href="produit.php?id=<?= (int) $recent['id'] ?>" class="carte-recent">
                    <strong><?= e($recent['nom']) ?></strong>
                    <span class="prix-petit"><?= e(formaterPrix($recent['prix'])) ?></span>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
