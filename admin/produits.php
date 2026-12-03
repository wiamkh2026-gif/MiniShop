<?php

$racine = '../';
require_once '../includes/init.php';
require_once '../modeles/produits.php';

exigerAdmin('../');

$produits = listerProduits($pdo);

$titrePage = 'Gestion des produits';
require_once '../includes/header.php';
?>

<section class="en-tete-page">
    <div>
        <h1>Gestion des produits</h1>
        <p class="texte-secondaire">Espace administrateur : ajout, modification et suppression.</p>
    </div>
    <a href="produit_form.php" class="bouton">Ajouter un produit</a>
</section>

<?php if (empty($produits)): ?>
    <div class="etat-vide">
        <p>Aucun produit enregistre dans la base.</p>
        <a href="produit_form.php" class="bouton">Creer le premier produit</a>
    </div>
<?php else: ?>
    <div class="conteneur-tableau">
        <table class="tableau">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nom</th>
                    <th>Slug</th>
                    <th>Categorie</th>
                    <th>Prix</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $produit): ?>
                    <tr>
                        <td>#<?= (int) $produit['id'] ?></td>
                        <td><strong><?= e($produit['nom']) ?></strong></td>
                        <td><code><?= e($produit['slug']) ?></code></td>
                        <td><?= e($produit['categorie']) ?></td>
                        <td><?= e(formaterPrix($produit['prix'])) ?></td>
                        <td><?= (int) $produit['stock'] ?></td>
                        <td class="cellule-actions">
                            <a href="produit_form.php?id=<?= (int) $produit['id'] ?>" class="bouton bouton-secondaire bouton-petit">
                                Modifier
                            </a>

                            <form
                                action="supprimer_produit.php"
                                method="post"
                                class="formulaire-inline"
                                onsubmit="return confirm('Supprimer ce produit definitivement ?');"
                            >
                                <?= champCsrf() ?>
                                <input type="hidden" name="id" value="<?= (int) $produit['id'] ?>">
                                <button type="submit" class="bouton bouton-danger bouton-petit">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
