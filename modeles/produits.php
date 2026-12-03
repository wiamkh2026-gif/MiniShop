<?php

function listerProduits(PDO $pdo, string $recherche = ''): array
{
    $recherche = trim($recherche);

    if ($recherche === '') {
        $stmt = $pdo->query('SELECT * FROM produits ORDER BY date_creation DESC, id DESC');
        return $stmt->fetchAll();
    }

    $motif = '%' . mb_strtolower($recherche, 'UTF-8') . '%';
    $sql = 'SELECT * FROM produits
            WHERE LOWER(nom) LIKE :mot_nom
               OR LOWER(description) LIKE :mot_desc
               OR LOWER(categorie) LIKE :mot_cat
            ORDER BY date_creation DESC, id DESC';

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':mot_nom' => $motif,
        ':mot_desc' => $motif,
        ':mot_cat' => $motif,
    ]);

    return $stmt->fetchAll();
}

function trouverProduitParId(PDO $pdo, int $id): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM produits WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $produit = $stmt->fetch();

    return $produit ?: null;
}

function trouverProduitsParIds(PDO $pdo, array $ids): array
{
    $idsPropres = [];
    foreach ($ids as $id) {
        $entier = (int) $id;
        if ($entier > 0 && !in_array($entier, $idsPropres, true)) {
            $idsPropres[] = $entier;
        }
    }

    if (empty($idsPropres)) {
        return [];
    }

    $marqueurs = implode(',', array_fill(0, count($idsPropres), '?'));
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id IN ($marqueurs)");
    $stmt->execute($idsPropres);
    $lignes = $stmt->fetchAll();

    $parId = [];
    foreach ($lignes as $ligne) {
        $parId[(int) $ligne['id']] = $ligne;
    }

    $ordonnes = [];
    foreach ($idsPropres as $id) {
        if (isset($parId[$id])) {
            $ordonnes[$id] = $parId[$id];
        }
    }

    return $ordonnes;
}

function genererSlugUnique(PDO $pdo, string $nom, ?int $ignorerId = null): string
{
    $base = genererSlug($nom);
    $candidat = $base;
    $compteur = 2;

    while (true) {
        if ($ignorerId !== null) {
            $stmt = $pdo->prepare('SELECT id FROM produits WHERE slug = :slug AND id <> :id LIMIT 1');
            $stmt->execute([':slug' => $candidat, ':id' => $ignorerId]);
        } else {
            $stmt = $pdo->prepare('SELECT id FROM produits WHERE slug = :slug LIMIT 1');
            $stmt->execute([':slug' => $candidat]);
        }

        if (!$stmt->fetch()) {
            return $candidat;
        }

        $candidat = $base . '-' . $compteur;
        $compteur++;
    }
}

function ajouterProduit(PDO $pdo, array $donnees): int
{
    $slug = genererSlugUnique($pdo, $donnees['nom']);

    $sql = 'INSERT INTO produits (nom, slug, description, prix, stock, categorie)
            VALUES (:nom, :slug, :description, :prix, :stock, :categorie)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => $donnees['nom'],
        ':slug' => $slug,
        ':description' => $donnees['description'],
        ':prix' => $donnees['prix'],
        ':stock' => $donnees['stock'],
        ':categorie' => $donnees['categorie'],
    ]);

    return (int) $pdo->lastInsertId();
}

function modifierProduit(PDO $pdo, int $id, array $donnees): bool
{
    $slug = genererSlugUnique($pdo, $donnees['nom'], $id);

    $sql = 'UPDATE produits
            SET nom = :nom,
                slug = :slug,
                description = :description,
                prix = :prix,
                stock = :stock,
                categorie = :categorie
            WHERE id = :id';
    $stmt = $pdo->prepare($sql);

    return $stmt->execute([
        ':nom' => $donnees['nom'],
        ':slug' => $slug,
        ':description' => $donnees['description'],
        ':prix' => $donnees['prix'],
        ':stock' => $donnees['stock'],
        ':categorie' => $donnees['categorie'],
        ':id' => $id,
    ]);
}

function supprimerProduit(PDO $pdo, int $id): bool
{
    $stmt = $pdo->prepare('DELETE FROM produits WHERE id = :id');
    return $stmt->execute([':id' => $id]);
}
