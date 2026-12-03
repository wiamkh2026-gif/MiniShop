<?php

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function estConnecte(): bool
{
    return isset($_SESSION['utilisateur']['id']);
}

function utilisateurCourant(): ?array
{
    return $_SESSION['utilisateur'] ?? null;
}

function estAdmin(): bool
{
    return estConnecte() && ($_SESSION['utilisateur']['role'] ?? '') === 'admin';
}

function exigerConnexion(string $racine = ''): void
{
    if (!estConnecte()) {
        definirFlash('info', 'Veuillez vous connecter pour acceder a cette page.');
        header('Location: ' . $racine . 'connexion.php');
        exit;
    }
}

function exigerAdmin(string $racine = '../'): void
{
    exigerConnexion($racine);

    if (!estAdmin()) {
        definirFlash('erreur', 'Acces reserve aux administrateurs.');
        header('Location: ' . $racine . 'index.php');
        exit;
    }
}

function connecterUtilisateur(array $utilisateur): void
{
    
    session_regenerate_id(true);

    $_SESSION['utilisateur'] = [
        'id' => (int) $utilisateur['id'],
        'nom' => $utilisateur['nom'],
        'email' => $utilisateur['email'],
        'role' => $utilisateur['role'],
    ];
}

function deconnecterUtilisateur(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function definirFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type' => $type,
        'message' => $message,
    ];
}

function recupererFlash(): ?array
{
    if (!isset($_SESSION['flash'])) {
        return null;
    }

    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
    return $flash;
}

function obtenirTokenCsrf(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function champCsrf(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(obtenirTokenCsrf()) . '">';
}

function verifierCsrf(): bool
{
    $tokenRecu = $_POST['csrf_token'] ?? '';
    $tokenSession = $_SESSION['csrf_token'] ?? '';

    return $tokenRecu !== '' && $tokenSession !== '' && hash_equals($tokenSession, $tokenRecu);
}


function compterArticlesPanier(): int
{
    if (!isset($_SESSION['panier']) || !is_array($_SESSION['panier'])) {
        return 0;
    }

    return (int) array_sum($_SESSION['panier']);
}
