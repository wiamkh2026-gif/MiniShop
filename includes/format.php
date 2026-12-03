<?php


function e(?string $valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}


function raccourcirTexte(string $texte, int $limite = 100): string
{
    $propre = trim($texte);

    if (mb_strlen($propre, 'UTF-8') <= $limite) {
        return $propre;
    }

    return rtrim(mb_substr($propre, 0, $limite, 'UTF-8')) . '…';
}


function genererSlug(string $nom): string
{
    $correspondances = [
        'À' => 'a', 'Á' => 'a', 'Â' => 'a', 'Ã' => 'a', 'Ä' => 'a', 'Å' => 'a',
        'à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a',
        'Ç' => 'c', 'ç' => 'c',
        'È' => 'e', 'É' => 'e', 'Ê' => 'e', 'Ë' => 'e',
        'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e',
        'Ì' => 'i', 'Í' => 'i', 'Î' => 'i', 'Ï' => 'i',
        'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
        'Ñ' => 'n', 'ñ' => 'n',
        'Ò' => 'o', 'Ó' => 'o', 'Ô' => 'o', 'Õ' => 'o', 'Ö' => 'o',
        'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o',
        'Ù' => 'u', 'Ú' => 'u', 'Û' => 'u', 'Ü' => 'u',
        'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u',
        'Ý' => 'y', 'ý' => 'y', 'ÿ' => 'y',
    ];

    $sansAccents = strtr(trim($nom), $correspondances);
    $minuscules = mb_strtolower($sansAccents, 'UTF-8');
    $slug = preg_replace('/[^a-z0-9]+/', '-', $minuscules);
    $slug = trim((string) $slug, '-');

    return $slug !== '' ? $slug : 'produit';
}


function formaterPrix(float|int|string $prix): string
{
    return number_format((float) $prix, 2, ',', ' ') . ' MAD';
}
