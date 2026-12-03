<?php

$racine = '';
require_once 'includes/init.php';
require_once 'modeles/produits.php';


if (isset($_GET['effacer_recherche'])) {
    effacerDerniereRecherche();
    header('Location: index.php');
    exit;
}

if (isset($_GET['effacer_recents'])) {
    effacerProduitsRecents();
    header('Location: index.php');
    exit;
}

$motCle = trim($_GET['q'] ?? '');
if ($motCle !== '') {
    enregistrerDerniereRecherche($motCle);
}

$derniereRecherche = obtenirDerniereRecherche();
$produits = listerProduits($pdo, $motCle);

$idsRecents = obtenirIdsRecents();
$produitsRecents = trouverProduitsParIds($pdo, $idsRecents);

$titrePage = 'Catalogue';
require_once 'includes/header.php';
?>

<section class="en-tete-page">
    <div>
        <h1>Catalogue des produits</h1>
        <p class="texte-secondaire">Materiel et accessoires informatiques disponibles en boutique.</p>
    </div>
</section>

<section class="zone-recherche">
    <form action="index.php" method="get" class="barre-recherche">
        <label for="champ-recherche" class="lecteur-seul">Rechercher un produit</label>
        <input
            type="text"
            id="champ-recherche"
            name="q"
            value="<?= e($motCle) ?>"
            placeholder="Rechercher par nom, description ou catégorie..."
            class="champ-texte"
        >
        <button type="submit" class="bouton">Rechercher</button>
        <?php if ($motCle !== ''): ?>
            <a href="index.php" class="bouton bouton-secondaire">Reinitialiser</a>
        <?php endif; ?>
    </form>

    <?php if ($derniereRecherche !== ''): ?>
        <div class="info-cookie">
            <span>Derniere recherche memorisee :</span>
            <a href="index.php?q=<?= urlencode($derniereRecherche) ?>" class="lien-puce">
                <?= e($derniereRecherche) ?>
            </a>
            <a href="index.php?effacer_recherche=1" class="lien-discret">Effacer</a>
        </div>
    <?php endif; ?>
</section>

<?php if ($motCle !== ''): ?>
    <p class="resume-resultat">
        <?= count($produits) ?> produit(s) trouve(s) pour « <?= e($motCle) ?> ».
    </p>
<?php endif; ?>

<?php if (empty($produits)): ?>
    <div class="etat-vide">
        <p>Aucun produit ne correspond a votre recherche.</p>
        <a href="index.php" class="bouton bouton-secondaire">Afficher tout le catalogue</a>
    </div>
<?php else: ?>
    <section class="grille-produits" aria-label="Liste des produits">
        <?php foreach ($produits as $produit): ?>
            <article class="carte-produit">
                <div class="carte-haut">
                    <span class="badge-categorie"><?= e($produit['categorie']) ?></span>
                    <?php if ((int) $produit['stock'] > 0): ?>
                        <span class="statut-stock disponible">En stock (<?= (int) $produit['stock'] ?>)</span>
                    <?php else: ?>
                        <span class="statut-stock rupture">Rupture de stock</span>
                    <?php endif; ?>
                </div>

                <h2 class="carte-titre">
                    <a href="produit.php?id=<?= (int) $produit['id'] ?>">
                        <?= e($produit['nom']) ?>
                    </a>
                </h2>

                <p class="carte-slug">Réf. : <?= e($produit['slug']) ?></p>

                <p class="carte-description">
                    <?= e(raccourcirTexte($produit['description'], 100)) ?>
                </p>

                <div class="carte-pied">
                    <span class="prix"><?= e(formaterPrix($produit['prix'])) ?></span>

                    <div class="carte-actions">
                        <a href="produit.php?id=<?= (int) $produit['id'] ?>" class="bouton bouton-contour bouton-petit">
                            Détails
                        </a>

                        <?php if ((int) $produit['stock'] > 0): ?>
                            <form action="panier.php" method="post" class="formulaire-inline">
                                <?= champCsrf() ?>
                                <input type="hidden" name="action" value="ajouter">
                                <input type="hidden" name="produit_id" value="<?= (int) $produit['id'] ?>">
                                <input type="hidden" name="quantite" value="1">
                                <button type="submit" class="bouton bouton-petit">Ajouter</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
<?php endif; ?>

<?php if (!empty($produitsRecents)): ?>
    <section class="section-recents">
        <div class="entete-section">
            <h2>Derniers produits consultes</h2>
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
