<?php

require_once __DIR__ . "/config/site.php";

$stmt = $pdo->query("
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
    ORDER BY ordre ASC, mandat_debut ASC, id ASC
");

$presidents = $stmt->fetchAll();


function presidentInitiales($nom)
{
    $mots = preg_split('/\s+/', trim($nom));

    if (count($mots) >= 2) {
        return strtoupper(
            substr($mots[0], 0, 1) .
            substr($mots[count($mots) - 1], 0, 1)
        );
    }

    return strtoupper(substr($nom, 0, 2));
}


function presidentMandat($debut, $fin)
{
    if (!$debut) {
        return "Mandat non renseigné";
    }

    if (!$fin) {
        return "Depuis " . e($debut);
    }

    return e($debut) . " – " . e($fin);
}

?>

<?php require_once __DIR__ . "/includes/header.php"; ?>


<section class="hero-background">

    <div class="container">

        <section class="section">

            <h2 class="section-title">
                👑 Nos Présidents
            </h2>

            <p style="text-align:center;">
                Découvrez les différentes personnes qui ont dirigé
                l’Amicale des Étudiants Ressortissants de Louga à Ziguinchor.
            </p>

        </section>


        <section class="section">

            <h2 class="section-title">
                Histoire de la présidence
            </h2>

            <?php if (empty($presidents)): ?>

                <div class="card" style="text-align:center;">
                    Aucun président n’est actuellement enregistré.
                </div>

            <?php else: ?>

                <div class="presidents-grid">

                    <?php foreach ($presidents as $president): ?>

                        <?php
                        $nom = trim($president["nom"]);
                        $photo = trim((string) $president["photo"]);
                        $estFondateur = (bool) $president["fondateur"];
                        ?>

                        <article
                            class="president-card
                            <?= $estFondateur ? "founder" : "" ?>"
                        >

                            <div class="president-photo-wrapper">

                                <?php if (!empty($photo)): ?>

                                    <img
                                        src="<?= e($photo) ?>"
                                        alt="Photo de <?= e($nom) ?>"
                                    >

                                <?php else: ?>

                                    <div class="avatar">
                                        <?= e(presidentInitiales($nom)) ?>
                                    </div>

                                <?php endif; ?>

                            </div>


                            <div class="president-info">

                                <?php if ($estFondateur): ?>

                                    <span class="badge-founder">
                                        Membre fondateur
                                    </span>

                                <?php endif; ?>


                                <h3>
                                    <?= e($nom) ?>
                                </h3>


                                <div class="president-poste">
                                    Président de l’AERL
                                </div>


                                <div class="president-mandat">

                                    <strong>Mandat :</strong>

                                    <?= presidentMandat(
                                        $president["mandat_debut"],
                                        $president["mandat_fin"]
                                    ) ?>

                                </div>


                                <?php if (!empty($president["biographie"])): ?>

                                    <div class="president-bio">

                                        <?= nl2br(
                                            e($president["biographie"])
                                        ) ?>

                                    </div>

                                <?php endif; ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </div>

</section>


<?php require_once __DIR__ . "/includes/footer.php"; ?>