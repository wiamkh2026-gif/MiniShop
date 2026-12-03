<?php

function creerCommande(PDO $pdo, int $utilisateurId, array $panier): int
{
    if (empty($panier)) {
        throw new RuntimeException('Votre panier est vide.');
    }

    $pdo->beginTransaction();

    try {
        $lignesValidees = [];
        $totalGeneral = 0.0;

        $stmtVerif = $pdo->prepare('SELECT id, nom, prix, stock FROM produits WHERE id = :id FOR UPDATE');
        $stmtMajStock = $pdo->prepare('UPDATE produits SET stock = stock - :quantite WHERE id = :id');

        foreach ($panier as $produitId => $quantite) {
            $produitId = (int) $produitId;
            $quantite = (int) $quantite;

            if ($quantite <= 0) {
                continue;
            }

            $stmtVerif->execute([':id' => $produitId]);
            $produit = $stmtVerif->fetch();

            if (!$produit) {
                throw new RuntimeException('Un produit du panier n\'existe plus dans le catalogue.');
            }

            if ((int) $produit['stock'] < $quantite) {
                throw new RuntimeException(
                    'Stock insuffisant pour « ' . $produit['nom'] . ' » (disponible : ' . (int) $produit['stock'] . ').'
                );
            }

            $prixUnitaire = (float) $produit['prix'];
            $sousTotal = $prixUnitaire * $quantite;
            $totalGeneral += $sousTotal;

            $lignesValidees[] = [
                'produit_id' => $produitId,
                'nom_produit' => $produit['nom'],
                'prix_unitaire' => $prixUnitaire,
                'quantite' => $quantite,
                'sous_total' => $sousTotal,
            ];

            $stmtMajStock->execute([
                ':quantite' => $quantite,
                ':id' => $produitId,
            ]);
        }

        if (empty($lignesValidees)) {
            throw new RuntimeException('Aucun article valide dans le panier.');
        }

        $stmtCommande = $pdo->prepare(
            'INSERT INTO commandes (utilisateur_id, total, statut) VALUES (:utilisateur_id, :total, :statut)'
        );
        $stmtCommande->execute([
            ':utilisateur_id' => $utilisateurId,
            ':total' => $totalGeneral,
            ':statut' => 'Validée',
        ]);

        $commandeId = (int) $pdo->lastInsertId();

        $stmtLigne = $pdo->prepare(
            'INSERT INTO lignes_commande (commande_id, produit_id, nom_produit, prix_unitaire, quantite, sous_total)
             VALUES (:commande_id, :produit_id, :nom_produit, :prix_unitaire, :quantite, :sous_total)'
        );

        foreach ($lignesValidees as $ligne) {
            $stmtLigne->execute([
                ':commande_id' => $commandeId,
                ':produit_id' => $ligne['produit_id'],
                ':nom_produit' => $ligne['nom_produit'],
                ':prix_unitaire' => $ligne['prix_unitaire'],
                ':quantite' => $ligne['quantite'],
                ':sous_total' => $ligne['sous_total'],
            ]);
        }

        $pdo->commit();
        return $commandeId;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function listerCommandesUtilisateur(PDO $pdo, int $utilisateurId): array
{
    $stmt = $pdo->prepare(
        'SELECT * FROM commandes WHERE utilisateur_id = :utilisateur_id ORDER BY date_commande DESC, id DESC'
    );
    $stmt->execute([':utilisateur_id' => $utilisateurId]);
    $commandes = $stmt->fetchAll();

    return attacherLignesCommandes($pdo, $commandes);
}

function listerToutesCommandes(PDO $pdo): array
{
    $sql = 'SELECT c.*, u.nom AS nom_client, u.email AS email_client
            FROM commandes c
            INNER JOIN utilisateurs u ON u.id = c.utilisateur_id
            ORDER BY c.date_commande DESC, c.id DESC';
    $commandes = $pdo->query($sql)->fetchAll();

    return attacherLignesCommandes($pdo, $commandes);
}

function attacherLignesCommandes(PDO $pdo, array $commandes): array
{
    if (empty($commandes)) {
        return [];
    }

    $ids = array_column($commandes, 'id');
    $marqueurs = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT * FROM lignes_commande WHERE commande_id IN ($marqueurs) ORDER BY id ASC");
    $stmt->execute($ids);
    $toutesLignes = $stmt->fetchAll();

    $lignesParCommande = [];
    foreach ($toutesLignes as $ligne) {
        $lignesParCommande[(int) $ligne['commande_id']][] = $ligne;
    }

    foreach ($commandes as &$commande) {
        $id = (int) $commande['id'];
        $commande['lignes'] = $lignesParCommande[$id] ?? [];
    }
    unset($commande);

    return $commandes;
}
