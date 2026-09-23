<?php

require_once __DIR__ . "/config/site.php";


/*
|--------------------------------------------------------------------------
| PRÉSIDENTS
|--------------------------------------------------------------------------
*/

$stmtPresidents = $pdo->query("
    SELECT
        id,
        nom,
        photo,
        mandat_debut,
        mandat_fin,
        fondateur,
        biographie,
        ordre
    FROM presidents
    WHERE actif = TRUE
    ORDER BY ordre ASC, id ASC
");

$presidents = $stmtPresidents->fetchAll();


/*
|--------------------------------------------------------------------------
| CONTENU DYNAMIQUE
|--------------------------------------------------------------------------
*/

$historique = site_info(
    "Historique",
    "L’historique de l’AERL sera bientôt complété."
);

$mission = site_info(
    "Mission",
    "Notre mission est de favoriser la solidarité, l'accompagnement et la réussite des étudiants."
);

$vision = site_info(
    "Vision",
    "Construire une amicale forte, solidaire et engagée."
);


/*
|--------------------------------------------------------------------------
| ÉVÉNEMENTS
|--------------------------------------------------------------------------
*/

$stmtEvenements = $pdo->query("
    SELECT
        id,
        titre,
        description,
        date_evenement,
        heure,
        lieu
    FROM evenements
    WHERE publie = 1
    ORDER BY date_evenement ASC, id ASC
");

$evenements = $stmtEvenements->fetchAll();


/*
|--------------------------------------------------------------------------
| ALBUMS ASSOCIÉS AUX ÉVÉNEMENTS
|--------------------------------------------------------------------------
|
| Si plusieurs albums sont associés au même événement,
| on garde le dernier album créé.
|
*/

$stmtAlbumsEvenements = $pdo->query("
    SELECT
        id,
        evenement_id,
        titre
    FROM albums
    WHERE evenement_id IS NOT NULL
    ORDER BY id DESC
");

$albumsEvenements = $stmtAlbumsEvenements->fetchAll();

$albumsParEvenement = [];

foreach ($albumsEvenements as $album) {

    if (!isset($albumsParEvenement[$album["evenement_id"]])) {

        $albumsParEvenement[$album["evenement_id"]] = $album;

    }

}

?>

<?php require_once __DIR__ . "/includes/header.php"; ?>


<section class="hero-background">

    <div class="container">


        <!-- =====================================================
             HISTORIQUE
        ====================================================== -->

        <section class="section">

            <h2 class="section-title">

                <img
                    src="images/historique.png"
                    class="section-icon"
                    alt="Historique"
                >

                Historique

            </h2>


            <div class="card">

                <p>
                    <?= nl2br(e($historique)) ?>
                </p>

            </div>

        </section>



        <!-- =====================================================
             PRÉSIDENTS
        ====================================================== -->

        <section class="section">

            <h2 class="section-title">
                👑 Nos Présidents
            </h2>

            <div class="pres-row center">


                <div class="pres-card founder">

                    <img src="images/fondateur.jpeg">

                    <h3>
                        Dr Adama Ndiaye
                    </h3>

                    <p>
                        Président Fondateur
                    </p>

                    <span>
                        2015 - 2017
                    </span>

                </div>

            </div>


            <!-- Ligne 2 -->

            <div class="pres-row two">

                <div class="pres-card">

                    <div class="avatar">
                        PL
                    </div>

                    <h4>
                        Pape Lo
                    </h4>

                    <p>
                        2017 - 2018
                    </p>

                </div>


                <div class="pres-card">

                    <div class="avatar">
                        PM
                    </div>

                    <h4>
                        Pape Mbaye
                    </h4>

                    <p>
                        2018 - 2019
                    </p>

                </div>

            </div>


            <!-- Ligne 3 -->

            <div class="pres-row three">

                <div class="pres-card">

                    <img
                        src="images/massamba.jpeg"
                        alt="Massamba Sow"
                    >

                    <h4>
                        Massamba Sow
                    </h4>

                    <p>
                        2020 - 2022
                    </p>

                </div>


                <div class="pres-card">

                    <img
                        src="images/baidy.jpeg"
                        alt="Baïdy Ba"
                    >

                    <h4>
                        Baïdy Ba
                    </h4>

                    <p>
                        2023 - 2024
                    </p>

                </div>


                <div class="pres-card">

                    <img
                        src="images/nass.jpeg"
                        alt="Nassirou Ba"
                    >

                    <h4>
                        Nassirou Ba
                    </h4>

                    <p>
                        2024 - 2025
                    </p>

                </div>

            </div>


            <?php if (!empty($presidents)): ?>

              <div class="presidents-dynamic">

    <?php foreach ($presidents as $president): ?>

        <div class="pres-card">

            <?php if (!empty($president["photo"])): ?>

                <img
                    src="<?= e($president["photo"]) ?>"
                    alt="<?= e($president["nom"]) ?>"
                >

            <?php else: ?>

                <div class="avatar">

                    <?php
                    $parts = explode(
                        " ",
                        trim($president["nom"])
                    );

                    $initiales = "";

                    foreach ($parts as $part) {

                        if ($part !== "") {

                            $initiales .= strtoupper(
                                substr($part, 0, 1)
                            );

                        }

                        if (strlen($initiales) >= 2) {
                            break;
                        }
                    }

                    echo e($initiales);
                    ?>

                </div>

            <?php endif; ?>


            <?php if ($president["fondateur"]): ?>

                <h3>
                    <?= e($president["nom"]) ?>
                </h3>

                <p>
                    Président Fondateur
                </p>

            <?php else: ?>

                <h4>
                    <?= e($president["nom"]) ?>
                </h4>

            <?php endif; ?>


            <p>

                <?= e($president["mandat_debut"]) ?>

                -

                <?php
                if (!empty($president["mandat_fin"])) {
                    echo e($president["mandat_fin"]);
                } else {
                    echo "Présent";
                }
                ?>

            </p>

        </div>

    <?php endforeach; ?>

</div>

<style>

.presidents-dynamic {
    display: grid !important;

    grid-template-columns: repeat(4, 1fr) !important;

    gap: 24px !important;

    width: 100% !important;

    margin: 30px auto !important;

    padding: 0 !important;
}


.presidents-dynamic .pres-card {
    width: 100% !important;

    margin: 0 !important;

    box-sizing: border-box !important;

    text-align: center !important;

    background: white !important;

    border-radius: 14px !important;

    padding: 18px !important;

    box-shadow: 0 4px 15px rgba(0,0,0,0.08) !important;
}


.presidents-dynamic .pres-card img,
.presidents-dynamic .pres-card .avatar {
    width: 90px !important;

    height: 90px !important;

    object-fit: cover !important;

    border-radius: 50% !important;

    display: block !important;

    margin: 0 auto 12px auto !important;
}


@media (max-width: 900px) {

    .presidents-dynamic {
        grid-template-columns: repeat(3, 1fr) !important;
    }

}


@media (max-width: 700px) {

    .presidents-dynamic {
        grid-template-columns: repeat(2, 1fr) !important;

        gap: 12px !important;
    }

}


@media (max-width: 400px) {

    .presidents-dynamic {
        grid-template-columns: repeat(2, 1fr) !important;

        gap: 8px !important;
    }

}

</style>
            <?php else: ?>

                <div class="card">

                    <p>
                        Aucun président enregistré pour le moment.
                    </p>

                </div>

            <?php endif; ?>


            <div class="section-more">

                <a
                    href="presidents.php"
                    class="btn-en-savoir-plus"
                >
                    En savoir plus →
                </a>

            </div>

        </section>



        <!-- =====================================================
             BUREAU EXÉCUTIF
        ====================================================== -->

        <section class="section">

            <h2 class="section-title">
                🏢 Notre Bureau Exécutif
            </h2>

            <div class="card">

                <p>
                    Découvrez les membres qui composent le bureau exécutif
                    de l'Amicale des Étudiants Ressortissants de Louga à Ziguinchor.
                </p>

                <p>
                    Le bureau assure la coordination et la gestion des
                    différentes activités de l'amicale.
                </p>

            </div>

            <div class="section-more">

                <a
                    href="bureau-public.php"
                    class="btn-en-savoir-plus"
                >
                    En savoir plus →
                </a>

            </div>

        </section>



        <!-- =====================================================
             COMMISSIONS
        ====================================================== -->

        <section class="section">

            <h2 class="section-title">
                🤝 Nos Commissions
            </h2>

            <div class="card">

                <p>
                    L'AERL s'appuie sur plusieurs commissions pour organiser
                    ses activités et accompagner les étudiants.
                </p>

                <p>
                    Découvrez les différentes commissions et leurs membres.
                </p>

            </div>

            <div class="section-more">

                <a
                    href="commissions-public.php"
                    class="btn-en-savoir-plus"
                >
                    En savoir plus →
                </a>

            </div>

        </section>



        <!-- =====================================================
             MISSION
        ====================================================== -->

        <section class="section">

            <h2 class="section-title">

                <img
                    src="images/mission.png"
                    class="section-icon"
                    alt="Mission"
                >

                Notre Mission

            </h2>


            <div class="card">

                <p>
                    <?= nl2br(e($mission)) ?>
                </p>

            </div>

        </section>



        <!-- =====================================================
             VISION
        ====================================================== -->

        <section class="section">

            <h2 class="section-title">
                🌟 Notre Vision
            </h2>


            <div class="card">

                <p>
                    <?= nl2br(e($vision)) ?>
                </p>

            </div>

        </section>



        <!-- =====================================================
             UNIVERSITÉ UASZ
        ====================================================== -->

        <section class="section">

            <h2 class="section-title">

                <img
                    src="images/logo-uasz.jpeg"
                    class="section-icon"
                    alt="UASZ"
                >

                Université Assane Seck de Ziguinchor

            </h2>


            <div class="card">

                <p>

                    L’Université Assane Seck de Ziguinchor est une
                    institution publique d’enseignement supérieur
                    située au sud du Sénégal.

                    <br><br>

                    Elle joue un rôle important dans la formation
                    des étudiants de la région et d’ailleurs.

                    <br><br>

                    C’est dans ce cadre que les étudiants de
                    l’Amicale des Étudiants Ressortissants de Louga
                    poursuivent leurs études et participent
                    activement à la vie universitaire.

                </p>

            </div>


            <div class="university-gallery">


                <div class="gallery-card">

                    <img
                        src="images/uasz.webp"
                        alt="Entrée principale"
                    >

                    <p>
                        Entrée principale de l’université
                    </p>

                </div>


                <div class="gallery-card">

                    <img
                        src="images/campus.jpg"
                        alt="Campus universitaire"
                    >

                    <p>
                        Campus universitaire
                    </p>

                </div>


                <div class="gallery-card">

                    <img
                        src="images/bu_centrale.jpg"
                        alt="Bibliothèque"
                    >

                    <p>
                        Bibliothèque universitaire
                    </p>

                </div>


                <div class="gallery-card">

                    <img
                        src="images/1776555960849.jpg"
                        alt="Restaurant universitaire"
                    >

                    <p>
                        Restaurant universitaire
                    </p>

                </div>


            </div>

        </section>

    </div>

</section>



<!-- =========================================================
     VALEURS
========================================================== -->

<section class="section values">

    <h2 class="section-title">

        <img
            src="images/valeurs.png"
            class="section-icon"
            alt="Valeurs"
        >

        Nos Valeurs

    </h2>


    <div class="values-grid">


        <div class="value-card">

            <img
                src="images/solidarity.png"
                class="icon"
                alt="Solidarité"
            >

            <p>
                Solidarité
            </p>

        </div>


        <div class="value-card">

            <img
                src="images/respect.png"
                class="icon"
                alt="Respect"
            >

            <p>
                Respect
            </p>

        </div>


        <div class="value-card">

            <img
                src="images/work.png"
                class="icon"
                alt="Travail"
            >

            <p>
                Travail
            </p>

        </div>


        <div class="value-card">

            <img
                src="images/engagement.png"
                class="icon"
                alt="Engagement"
            >

            <p>
                Engagement
            </p>

        </div>


        <div class="value-card">

            <img
                src="images/excellence.png"
                class="icon"
                alt="Excellence"
            >

            <p>
                Excellence
            </p>

        </div>


    </div>

</section>



<!-- =========================================================
     GALERIE
========================================================== -->

<section class="section">

    <h2 class="section-title">

        <img
            src="images/gallery.png"
            class="section-icon"
            alt="Galerie"
        >

        Galerie

    </h2>


    <p class="gallery-text">
        Quelques moments forts de notre amicale
    </p>


    <div class="gallery-grid">


        <div class="gallery-card">

            <img
                src="images/reunion.jpeg"
                alt="Réunion"
            >

            <p>
                Réunion générale de l’amicale
            </p>

        </div>


        <div class="gallery-card">

            <img
                src="images/sport.jpeg"
                alt="Activité"
            >

            <p>
                Activité culturelle et sportive
            </p>

        </div>


        <div class="gallery-card">

            <img
                src="images/accueil.jpeg"
                alt="Accueil"
            >

            <p>
                Journée de Yendou et de Parrainage
            </p>

        </div>


        <div class="gallery-card">

            <img
                src="images/presi.jpeg"
                alt="Président"
            >

            <p>
                Nouveau président élu
            </p>

        </div>


    </div>


    <div class="gallery-grid no-caption">

        <div class="gallery-card">

            <img
                src="images/img5.jpeg"
                alt=""
            >

        </div>


        <div class="gallery-card">

            <img
                src="images/img4.jpeg"
                alt=""
            >

        </div>


        <div class="gallery-card">

            <img
                src="images/am.jpeg"
                alt=""
            >

        </div>


        <div class="gallery-card">

            <img
                src="images/1.jpeg"
                alt=""
            >

        </div>


        <div class="gallery-card">

            <img
                src="images/2.jpeg"
                alt=""
            >

        </div>


        <div class="gallery-card">

            <img
                src="images/img7.jpeg"
                alt=""
            >

        </div>


        <div class="gallery-card">

            <img
                src="images/8.jpeg"
                alt=""
            >

        </div>


        <div class="gallery-card">

            <img
                src="images/10.jpeg"
                alt=""
            >

        </div>

    </div>

</section>


</section>


<!-- =========================================================
     ACCÈS ADMINISTRATEUR
========================================================== -->

<div class="admin-access">

    <a href="admin/login.php">
        Espace administration
    </a>

</div>

<style>

.admin-access {
    text-align: center;
    margin: 15px 0 8px;
}

.admin-access a {
    color: #2c313a;
    text-decoration: none;
    font-size: 11px;
    opacity: 0.65;
    transition: 0.3s;
}

.admin-access a:hover {
    color: #1e3a8a;
    opacity: 1;
}

</style>


<?php require_once __DIR__ . "/includes/footer.php"; ?>