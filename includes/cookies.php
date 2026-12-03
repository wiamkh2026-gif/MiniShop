<?php

define('COOKIE_THEME', 'minishop_theme');
define('COOKIE_RECHERCHE', 'minishop_recherche');
define('COOKIE_RECENTS', 'minishop_recents');
define('COOKIE_EMAIL', 'minishop_email');

define('DUREE_30_JOURS', 30 * 24 * 60 * 60);
define('DUREE_7_JOURS', 7 * 24 * 60 * 60);

function definirCookie(string $nom, string $valeur, int $dureeSecondes): void
{
    setcookie($nom, $valeur, [
        'expires' => time() + $dureeSecondes,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    $_COOKIE[$nom] = $valeur;
}

function lireCookie(string $nom, ?string $defaut = null): ?string
{
    if (!isset($_COOKIE[$nom])) {
        return $defaut;
    }

    return (string) $_COOKIE[$nom];
}

function supprimerCookie(string $nom): void
{
    setcookie($nom, '', [
        'expires' => time() - 3600,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    unset($_COOKIE[$nom]);
}

function obtenirTheme(): string
{
    $theme = lireCookie(COOKIE_THEME, 'clair');
    return $theme === 'sombre' ? 'sombre' : 'clair';
}

function enregistrerTheme(string $theme): void
{
    $valeur = $theme === 'sombre' ? 'sombre' : 'clair';
    definirCookie(COOKIE_THEME, $valeur, DUREE_30_JOURS);
}

function obtenirDerniereRecherche(): string
{
    return trim((string) lireCookie(COOKIE_RECHERCHE, ''));
}

function enregistrerDerniereRecherche(string $motCle): void
{
    $motCle = trim($motCle);
    if ($motCle === '') {
        return;
    }
    definirCookie(COOKIE_RECHERCHE, $motCle, DUREE_7_JOURS);
}

function effacerDerniereRecherche(): void
{
    supprimerCookie(COOKIE_RECHERCHE);
}

function obtenirIdsRecents(): array
{
    $brut = lireCookie(COOKIE_RECENTS);
    if ($brut === null || $brut === '') {
        return [];
    }

    $liste = json_decode($brut, true);
    if (!is_array($liste)) {
        return [];
    }

    
    $ids = [];
    foreach ($liste as $element) {
        $id = (int) $element;
        if ($id > 0 && !in_array($id, $ids, true)) {
            $ids[] = $id;
        }
    }

    return array_slice($ids, 0, 3);
}


function ajouterProduitRecent(int $produitId): void
{
    if ($produitId <= 0) {
        return;
    }

    $ids = obtenirIdsRecents();
    $ids = array_values(array_filter($ids, static fn(int $id): bool => $id !== $produitId));
    array_unshift($ids, $produitId);
    $ids = array_slice($ids, 0, 3);

    definirCookie(COOKIE_RECENTS, json_encode($ids), DUREE_30_JOURS);
}

function effacerProduitsRecents(): void
{
    supprimerCookie(COOKIE_RECENTS);
}

function obtenirEmailMemorise(): string
{
    return trim((string) lireCookie(COOKIE_EMAIL, ''));
}

function memoriserEmail(string $email): void
{
    definirCookie(COOKIE_EMAIL, trim($email), DUREE_30_JOURS);
}

function oublierEmail(): void
{
    supprimerCookie(COOKIE_EMAIL);
}
