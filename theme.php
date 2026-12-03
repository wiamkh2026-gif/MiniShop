<?php

$racine = '';
require_once 'includes/init.php';

$mode = ($_GET['mode'] ?? 'clair') === 'sombre' ? 'sombre' : 'clair';
enregistrerTheme($mode);

$retour = trim($_GET['retour'] ?? 'index.php');


if (
    $retour === '' ||
    str_starts_with($retour, 'http://') ||
    str_starts_with($retour, 'https://') ||
    str_starts_with($retour, '//') ||
    str_contains($retour, "\r") ||
    str_contains($retour, "\n")
) {
    $retour = 'index.php';
}

header('Location: ' . $retour);
exit;
