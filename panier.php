<?php

$racine = '';
require_once 'includes/init.php';
require_once 'modeles/produits.php';
require_once 'modeles/commandes.php';

exigerConnexion();

if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
    $_SESSION['panier'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        definirFlash('erreur', 'Jeton de securité invalide. Veuillez reessayer.');
        header('Location: panier.php');
        exit;
    }

    $action = $_POST['action'] ?? '';

    if ($action === 'ajouter') {
        $produitId = (int) ($_POST['produit_id'] ?? 0);
        $quantite = max(1, (int) ($_POST['quantite'] ?? 1));
        $produit = $produitId > 0 ? trouverProduitParId($pdo, $produitId) : null;

        if ($produit === null) {
            definirFlash('erreur', 'Produit introuvable.');
        } elseif ((int) $produit['stock'] <= 0) {
            definirFlash('erreur', 'Ce produit est en rupture de stock.');
        } else {
            $dejaAuPanier = (int) ($_SESSION['panier'][$produitId] ?? 0);
            $nouvelleQuantite = min((int) $produit['stock'], $dejaAuPanier + $quantite);
            $_SESSION['panier'][$produitId] = $nouvelleQuantite;
            definirFlash('succes', '« ' . $produit['nom'] . ' » a ete ajoute au panier.');
        }

        header('Location: panier.php');
        exit;
    }

    if ($action === 'modifier') {
        $quantites = $_POST['quantites'] ?? [];
        if (is_array($quantites)) {
            $produitsExistants = trouverProduitsParIds($pdo, array_keys($quantites));
            foreach ($quantites as $id => $qte) {
                $id = (int) $id;
                $qte = (int) $qte;
                if ($qte <= 0 || !isset($produitsExistants[$id])) {
                    unset($_SESSION['panier'][$id]);
                } else {
                    $stockMax = (int) $produitsExistants[$id]['stock'];
                    $_SESSION['panier'][$id] = min($qte, max(1, $stockMax));
                }
            }
            definirFlash('succes', 'Le panier a été mis à jour.');
        }

        header('Location: panier.php');
        exit;
    }

    if ($action === 'retirer') {
        $produitId = (int) ($_POST['produit_id'] ?? 0);
        unset($_SESSION['panier'][$produitId]);
        definirFlash('info', 'Article retire du panier.');
        header('Location: panier.php');
        exit;
    }

    if ($action === 'vider') {
        $_SESSION['panier'] = [];
        definirFlash('info', 'Votre panier a ete vide.');
        header('Location: panier.php');
        exit;
    }

    if ($action === 'valider') {
        try {
            $utilisateurId = (int) $_SESSION['utilisateur']['id'];
            $commandeId = creerCommande($pdo, $utilisateurId, $_SESSION['panier']);
            $_SESSION['panier'] = [];
            definirFlash('succes', 'Commande n°' . $commandeId . ' enregistree avec succes.');
            header('Location: commandes.php');
            exit;
        } catch (Throwable $e) {
            definirFlash('erreur', $e->getMessage());
            header('Location: panier.php');
            exit;
        }
    }
}


$produitsPanier = trouverProduitsParIds($pdo, array_keys($_SESSION['panier']));
$lignesPanier = [];

foreach ($_SESSION['panier'] as $produitId => $quantite) {
    $produitId = (int) $produitId;
    $quantite = (int) $quantite;

    if (!isset($produitsPanier[$produitId]) || $quantite <= 0) {
        unset($_SESSION['panier'][$produitId]);
        continue;
    }

    $produit = $produitsPanier[$produitId];
    $prixUnitaire = (float) $produit['prix'];
    $lignesPanier[] = [
        'produit' => $produit,
        'quantite' => $quantite,
        'sous_total' => $prixUnitaire * $quantite,
    ];
}


$sousTotaux = array_map(static fn(array $ligne): float => $ligne['sous_total'], $lignesPanier);
$totalGeneral = array_sum($sousTotaux);

$titrePage = 'Mon panier';
require_once 'includes/header.php';
?>

<section class="en-tete-page">
    <h1>Mon panier</h1>
    <a href="index.php" class="bouton bouton-contour bouton-petit">Continuer mes achats</a>
</section>

<?php if (empty($lignesPanier)): ?>
    <div class="etat-vide">
        <p>Votre panier est actuellement vide.</p>
        <a href="index.php" class="bouton">Parcourir le catalogue</a>
    </div>
<?php else: ?>
    <form action="panier.php" method="post" id="formulaire-maj-panier">
        <?= champCsrf() ?>
        <input type="hidden" name="action" value="modifier">

        <div class="conteneur-tableau">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantite</th>
                        <th>Sous-total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($lignesPanier as $ligne): ?>
                        <?php $p = $ligne['produit']; ?>
                        <tr>
                            <td>
                                <a href="produit.php?id=<?= (int) $p['id'] ?>" class="lien-produit">
                                    <?= e($p['nom']) ?>
                                </a>
                            </td>
                            <td><?= e(formaterPrix($p['prix'])) ?></td>
                            <td>
                                <input
                                    type="number"
                                    name="quantites[<?= (int) $p['id'] ?>]"
                                    value="<?= (int) $ligne['quantite'] ?>"
                                    min="0"
                                    max="<?= max(1, (int) $p['stock']) ?>"
                                    class="champ-nombre"
                                >
                            </td>
                            <td><strong><?= e(formaterPrix($ligne['sous_total'])) ?></strong></td>
                            <td>
                                <button
                                    type="submit"
                                    form="retirer-<?= (int) $p['id'] ?>"
                                    class="bouton bouton-danger bouton-petit"
                                >
                                    Retirer
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </form>

    <?php foreach ($lignesPanier as $ligne): ?>
        <form action="panier.php" method="post" id="retirer-<?= (int) $ligne['produit']['id'] ?>">
            <?= champCsrf() ?>
            <input type="hidden" name="action" value="retirer">
            <input type="hidden" name="produit_id" value="<?= (int) $ligne['produit']['id'] ?>">
        </form>
    <?php endforeach; ?>

    <div class="resume-panier">
        <div class="actions-panier-gauche">
            <button type="submit" form="formulaire-maj-panier" class="bouton bouton-secondaire">
                Mettre à jour les quantites
            </button>

            <form action="panier.php" method="post" class="formulaire-inline">
                <?= champCsrf() ?>
                <input type="hidden" name="action" value="vider">
                <button type="submit" class="bouton bouton-contour">Vider le panier</button>
            </form>
        </div>

        <div class="bloc-validation">
            <div class="total-general">
                <span>Total général :</span>
                <strong><?= e(formaterPrix($totalGeneral)) ?></strong>
            </div>

            <form action="panier.php" method="post">
                <?= champCsrf() ?>
                <input type="hidden" name="action" value="valider">
                <button type="submit" class="bouton">Valider la commande</button>
            </form>
        </div>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
