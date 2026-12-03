<?php

function trouverUtilisateurParEmail(PDO $pdo, string $email): ?array
{
    $stmt = $pdo->prepare('SELECT * FROM utilisateurs WHERE email = :email LIMIT 1');
    $stmt->execute([':email' => mb_strtolower(trim($email), 'UTF-8')]);
    $utilisateur = $stmt->fetch();

    return $utilisateur ?: null;
}

function creerUtilisateur(PDO $pdo, string $nom, string $email, string $motDePasse): int
{
    $empreinte = password_hash($motDePasse, PASSWORD_DEFAULT);

    $sql = 'INSERT INTO utilisateurs (nom, email, mot_de_passe, role)
            VALUES (:nom, :email, :mot_de_passe, :role)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nom' => trim($nom),
        ':email' => mb_strtolower(trim($email), 'UTF-8'),
        ':mot_de_passe' => $empreinte,
        ':role' => 'client',
    ]);

    return (int) $pdo->lastInsertId();
}
