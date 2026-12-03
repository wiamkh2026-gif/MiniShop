<?php

$racine = '';
require_once 'includes/init.php';
require_once 'modeles/utilisateurs.php';

if (estConnecte()) {
    header('Location: index.php');
    exit;
}

$nom = '';
$email = '';
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifierCsrf()) {
        $erreurs[] = 'Jeton de securite invalide. Veuillez recharger la page.';
    } else {
        $nom = trim($_POST['nom'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $motDePasse = $_POST['mot_de_passe'] ?? '';
        $confirmation = $_POST['confirmation'] ?? '';

        if (mb_strlen($nom, 'UTF-8') < 2) {
            $erreurs[] = 'Le nom doit contenir au moins 2 caracteres.';
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = 'Adresse e-mail invalide.';
        }

        if (mb_strlen($motDePasse, 'UTF-8') < 6) {
            $erreurs[] = 'Le mot de passe doit contenir au moins 6 caracteres.';
        } elseif ($motDePasse !== $confirmation) {
            $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
        }

        if (empty($erreurs) && trouverUtilisateurParEmail($pdo, $email) !== null) {
            $erreurs[] = 'Cette adresse e-mail est deja utilisee.';
        }

        if (empty($erreurs)) {
            creerUtilisateur($pdo, $nom, $email, $motDePasse);
            definirFlash('succes', 'Compte cree avec succes. Vous pouvez maintenant vous connecter.');
            header('Location: connexion.php');
            exit;
        }
    }
}

$titrePage = 'Inscription';
require_once 'includes/header.php';
?>

<div class="carte-formulaire">
    <h1>Creer un compte</h1>
    <p class="texte-secondaire">Inscrivez-vous pour passer commande sur MiniShop.</p>

    <?php if (!empty($erreurs)): ?>
        <div class="alerte alerte-erreur">
            <?php foreach ($erreurs as $erreur): ?>
                <p><?= e($erreur) ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form action="inscription.php" method="post" class="formulaire">
        <?= champCsrf() ?>

        <div class="groupe-champ">
            <label for="nom">Nom complet</label>
            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= e($nom) ?>"
                required
                minlength="2"
                class="champ-texte"
            >
        </div>

        <div class="groupe-champ">
            <label for="email">Adresse e-mail</label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= e($email) ?>"
                required
                class="champ-texte"
            >
        </div>

        <div class="groupe-champ">
            <label for="mot_de_passe">Mot de passe (6 caracteres minimum)</label>
            <input
                type="password"
                id="mot_de_passe"
                name="mot_de_passe"
                required
                minlength="6"
                class="champ-texte"
            >
        </div>

        <div class="groupe-champ">
            <label for="confirmation">Confirmer le mot de passe</label>
            <input
                type="password"
                id="confirmation"
                name="confirmation"
                required
                minlength="6"
                class="champ-texte"
            >
        </div>

        <button type="submit" class="bouton bouton-large">Creer mon compte</button>
    </form>

    <p class="lien-bas-formulaire">
        Déjà inscrit ? <a href="connexion.php">Se connecter</a>
    </p>
</div>

<?php require_once 'includes/footer.php'; ?>
