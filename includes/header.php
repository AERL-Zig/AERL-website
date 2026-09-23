<?php

if (!isset($site)) {
    require_once __DIR__ . "/../config/site.php";
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= e($site["nom_amicale"]) ?>
    </title>

    <link
        rel="stylesheet"
        href="/LOUGA_APP/Amical_APP/style.css"
    >

</head>

<body>

<header>

    <img
        src="<?= e($logo) ?>"
        class="logo"
        alt="Logo AERL"
    >

    <h1>
        <?= e($site["nom_amicale"]) ?>
    </h1>

</header>


<section class="hero">

    <h1>
        Bienvenue dans notre Amicale
    </h1>

    <p class="hero-subtitle">
        <?= e($slogan) ?>
    </p>

    <a
        href="/LOUGA_APP/Amical_APP/events.php"
        class="btn"
    >
        Découvrir les événements
    </a>

</section>


<nav>

    <a href="/LOUGA_APP/Amical_APP/index.php">
        Accueil
    </a>

    <a href="/LOUGA_APP/Amical_APP/events.php">
        Événements
    </a>

    <a href="/LOUGA_APP/Amical_APP/members.php">
        Membres
    </a>

    <a href="/LOUGA_APP/Amical_APP/login.php">
        Connexion
    </a>

</nav>