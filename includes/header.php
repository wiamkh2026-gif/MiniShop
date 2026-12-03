<?php

$titrePage = $titrePage ?? 'MiniShop';
$racine = $racine ?? '';
$themeActuel = $themeActuel ?? 'clair';
$utilisateur = utilisateurCourant();
$nbPanier = compterArticlesPanier();
$flash = recupererFlash();


$pageCourante = basename($_SERVER['PHP_SELF'] ?? 'index.php');
$retourTheme = ($racine === '../' ? 'admin/' : '') . $pageCourante;
if (!empty($_SERVER['QUERY_STRING'])) {
    $retourTheme .= '?' . $_SERVER['QUERY_STRING'];
}
$themeCible = $themeActuel === 'sombre' ? 'clair' : 'sombre';
$libelleTheme = $themeActuel === 'sombre' ? 'Theme clair' : 'Theme sombre';
?>
<!DOCTYPE html>
<html lang="fr" data-theme="<?= e($themeActuel) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($titrePage) ?> - MiniShop</title>
    <link rel="stylesheet" href="<?= e($racine) ?>assets/css/style.css">
</head>
<body>
<header class="entete">
    <div class="conteneur entete-contenu">
        <a href="<?= e($racine) ?>index.php" class="marque">MiniShop</a>

        <nav class="navigation" aria-label="Navigation principale">
            <a href="<?= e($racine) ?>index.php" class="lien-nav">Catalogue</a>
            <a href="<?= e($racine) ?>panier.php" class="lien-nav">
                Panier<?php if ($nbPanier > 0): ?> <span class="badge-compteur"><?= $nbPanier ?></span><?php endif; ?>
            </a>

            <?php if ($utilisateur !== null): ?>
                <a href="<?= e($racine) ?>commandes.php" class="lien-nav">Commandes</a>
                <?php if (estAdmin()): ?>
                    <a href="<?= e($racine) ?>admin/produits.php" class="lien-nav">Administration</a>
                <?php endif; ?>
            <?php endif; ?>
        </nav>

        <div class="actions-entete">
            <a href="<?= e($racine) ?>theme.php?mode=<?= e($themeCible) ?>&amp;retour=<?= urlencode($retourTheme) ?>"
               class="bouton bouton-contour bouton-petit">
                <?= e($libelleTheme) ?>
            </a>

            <?php if ($utilisateur !== null): ?>
                <span class="utilisateur-info"><?= e($utilisateur['nom']) ?></span>
                <a href="<?= e($racine) ?>deconnexion.php" class="bouton bouton-secondaire bouton-petit">Deconnexion</a>
            <?php else: ?>
                <a href="<?= e($racine) ?>connexion.php" class="bouton bouton-secondaire bouton-petit">Connexion</a>
                <a href="<?= e($racine) ?>inscription.php" class="bouton bouton-petit">Inscription</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<main class="conteneur contenu-principal">
    <?php if ($flash !== null): ?>
        <div class="alerte alerte-<?= e($flash['type']) ?>" role="alert">
            <?= e($flash['message']) ?>
        </div>
    <?php endif; ?>
