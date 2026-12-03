<?php

$racine = '';
require_once 'includes/init.php';

deconnecterUtilisateur();

header('Location: connexion.php?deconnecte=1');
exit;
