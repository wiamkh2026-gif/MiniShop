<?php

$racine = '';
require_once 'includes/init.php';
require_once 'modeles/utilisateurs.php';

if (estConnecte()) {
    header('Location: index.php');
    exit;
}

$emailMemorise = obtenirEmailMemorise();
$email = $emailMemorise;
$seSouvenir = $emailMemorise !== '';
$erreurs = [];

if (isset($_GET['deconnecte'])) {
    $messageInfo = 'Vous avez ete deconnecte.';
} else {
    $messageInfo = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        $erreurs[] = 'Jeton de securite invalide. Veuillez recharger la page.';
    } else {
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $seSouvenir = isset($_POST['se_souvenir']);

        if ($email === '' || $motDePasse === '') {
            $erreurs[] = 'Veuillez saisir votre e-mail et votre mot de passe.';
        } else {
            $utilisateur = trouverUtilisateurParEmail($pdo, $email);

            if ($utilisateur === null || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
                $erreurs[] = 'Identifiants incorrects.';
            } else {
                if ($seSouvenir) {
                    memoriserEmail($email);
                } else {
                    oublierEmail();
                }

                connecterUtilisateur($utilisateur);
                definirFlash('succes', 'Bienvenue, ' . $utilisateur['nom'] . '.');
                header('Location: index.php');
                exit;
            }
        }
    }
}

$titrePage = 'Connexion';
require_once 'includes/header.php';
?>

<div class="carte-formulaire">
    <h1>Connexion</h1>
    <p class="texte-secondaire">Accedez a votre panier et a vos commandes.</p>

    <?php if ($messageInfo !== null): ?>
        <div class="alerte alerte-info"><?= e($messageInfo) ?></div>
    <?php endif; ?>

    <?php if (!empty($erreurs)): ?>
        <div class="alerte alerte-erreur">
            <?php foreach ($erreurs as $erreur): ?>
                <p><?= e($erreur) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="connexion.php" method="post" class="formulaire">
        <?= champCsrf() ?>

        <div class="groupe-champ">
            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                required
                autocomplete="email"
                class="champ-texte"
            >
        </div>

        <div class="groupe-champ">
            <label for="mot_de_passe">Mot de passe</label>
            <input
                type="password"
                id="mot_de_passe"
                name="mot_de_passe"
                required
                autocomplete="current-password"
                class="champ-texte"
            >
        </div>

        <div class="groupe-case">
            <label class="etiquette-case">
                <input type="checkbox" name="se_souvenir" value="1" <?= $seSouvenir ? 'checked' : '' ?>>
                <span>Se souvenir de mon e-mail</span>
            </label>
        </div>

        <button type="submit" class="bouton bouton-large">Se connecter</button>
    </form>

    <p class="lien-bas-formulaire">
        Pas encore de compte ? <a href="inscription.php">Creer un compte</a>
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>
