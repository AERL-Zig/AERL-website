<?php

require_once __DIR__ . "/database.php";

/*
|--------------------------------------------------------------------------
| PARAMÈTRES DU SITE
|--------------------------------------------------------------------------
*/

$stmtSite = $pdo->query("
    SELECT *
    FROM parametres
    LIMIT 1
");

$site = $stmtSite->fetch();

if (!$site) {
    $site = [
        "nom_amicale" => "Amicale des Étudiants Ressortissants de Louga à Ziguinchor",
        "slogan" => "Unis par la solidarité • guidés vers la réussite • fiers de nos origines",
        "logo" => "images/Logo.jpeg",
        "banniere" => "",
        "email" => "",
        "telephone" => "",
        "adresse" => "Université Assane Seck de Ziguinchor",
        "facebook" => "",
        "instagram" => "",
        "linkedin" => "",
        "youtube" => "",
        "whatsapp" => ""
    ];
}


/*
|--------------------------------------------------------------------------
| INFORMATIONS DU SITE
|--------------------------------------------------------------------------
*/

$stmtInfos = $pdo->query("
    SELECT section, contenu
    FROM informations
");

$infos = [];

while ($row = $stmtInfos->fetch()) {
    $infos[$row["section"]] = $row["contenu"];
}


/*
|--------------------------------------------------------------------------
| FONCTION : récupérer une information
|--------------------------------------------------------------------------
*/

function site_info($section, $fallback = "")
{
    global $infos;

    if (isset($infos[$section]) && trim($infos[$section]) !== "") {
        return $infos[$section];
    }

    return $fallback;
}


/*
|--------------------------------------------------------------------------
| FONCTION : sécuriser l'affichage HTML
|--------------------------------------------------------------------------
*/

function e($value)
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        "UTF-8"
    );
}


/*
|--------------------------------------------------------------------------
| LOGO
|--------------------------------------------------------------------------
*/

$logo = !empty($site["logo"])
    ? $site["logo"]
    : "images/Logo.jpeg";


/*
|--------------------------------------------------------------------------
| SLOGAN
|--------------------------------------------------------------------------
*/

$slogan = !empty($site["slogan"])
    ? $site["slogan"]
    : "Unis par la solidarité • guidés vers la réussite • fiers de nos origines";