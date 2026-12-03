<?php

$racine = '../';
require_once '../includes/init.php';
require_once '../modeles/produits.php';

exigerAdmin('../');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifierCsrf()) {
    definirFlash('erreur', 'Requete invalide.');
    header('Location: produits.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0 && supprimerProduit($pdo, $id)) {
    definirFlash('succes', 'Le produit a ete supprime.');
} else {
    definirFlash('erreur', 'Impossible de supprimer ce produit.');
}

header('Location: produits.php');
exit;
