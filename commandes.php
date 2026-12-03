<?php

$racine = '';
require_once 'includes/init.php';
require_once 'modeles/commandes.php';

exigerConnexion();

$utilisateur = utilisateurCourant();
$mesCommandes = listerCommandesUtilisateur($pdo, (int) $utilisateur['id']);
$toutesCommandes = estAdmin() ? listerToutesCommandes($pdo) : [];

$titrePage = 'Mes commandes';
require_once 'includes/header.php';
?>

<section class="en-tete-page">
    <h1>Historique de mes commandes</h1>
    <a href="index.php" class="bouton bouton-contour bouton-petit">Retour au catalogue</a>
</section>

<?php if (empty($mesCommandes)): ?>
    <div class="etat-vide">
        <p>Vous n'avez encore passe aucune commande.</p>
        <a href="index.php" class="bouton">Decouvrir les produits</a>
    </div>
<?php else: ?>
    <div class="liste-commandes">
        <?php foreach ($mesCommandes as $commande): ?>
            <article class="carte-commande">
                <div class="commande-entete">
                    <div>
                        <strong>Commande n°<?= (int) $commande['id'] ?></strong>
                        <span class="texte-secondaire">
                            le <?= e(date('d/m/Y à H:i', strtotime($commande['date_commande']))) ?>
                        </span>
                    </div>
                    <div class="commande-meta">
                        <span class="badge-statut"><?= e($commande['statut']) ?></span>
                        <strong class="prix"><?= e(formaterPrix($commande['total'])) ?></strong>
                    </div>
                </div>

                <?php if (!empty($commande['lignes'])): ?>
                    <div class="conteneur-tableau">
                        <table class="tableau tableau-compact">
                            <thead>
                                <tr>
                                    <th>Produit</th>
                                    <th>Prix unitaire</th>
                                    <th>Quantite</th>
                                    <th>Sous-total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($commande['lignes'] as $ligne): ?>
                                    <tr>
                                        <td><?= e($ligne['nom_produit']) ?></td>
                                        <td><?= e(formaterPrix($ligne['prix_unitaire'])) ?></td>
                                        <td><?= (int) $ligne['quantite'] ?></td>
                                        <td><?= e(formaterPrix($ligne['sous_total'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php if (estAdmin() && !empty($toutesCommandes)): ?>
    <section class="section-admin-commandes">
        <h2>Suivi global des commandes (administration)</h2>
        <div class="conteneur-tableau">
            <table class="tableau">
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Client</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($toutesCommandes as $cmd): ?>
                        <tr>
                            <td>#<?= (int) $cmd['id'] ?></td>
                            <td><?= e($cmd['nom_client']) ?> (<?= e($cmd['email_client']) ?>)</td>
                            <td><?= e(date('d/m/Y H:i', strtotime($cmd['date_commande']))) ?></td>
                            <td><span class="badge-statut"><?= e($cmd['statut']) ?></span></td>
                            <td><strong><?= e(formaterPrix($cmd['total'])) ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>
