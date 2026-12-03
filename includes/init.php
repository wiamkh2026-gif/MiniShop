<?php

$racine = $racine ?? '';

require_once $racine . 'config/db.php';
require_once $racine . 'includes/format.php';
require_once $racine . 'includes/cookies.php';
require_once $racine . 'includes/auth.php';

$pdo = getPDO();
$themeActuel = obtenirTheme();
