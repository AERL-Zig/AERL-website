<?php

require_once __DIR__ . "/config/site.php";


$stmt = $pdo->query("
    SELECT
        id,
        nom,
        poste,
        photo,
        telephone,
        email,
        ordre
    FROM bureau_executif
    WHERE actif = TRUE
    ORDER BY ordre ASC, id ASC
");

$bureau = $stmt->fetchAll();


function bureauInitiales($nom)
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

?>

<?php require_once __DIR__ . "/includes/header.php"; ?>

<style>
/* =========================================================
   BUREAU EXÉCUTIF
   DISPOSITION DES CARTES
   ========================================================= */

.bureau-grid {
    display: grid !important;

    grid-template-columns: repeat(4, minmax(0, 1fr)) !important;

    gap: 24px !important;

    width: 100% !important;

    margin: 30px 0 !important;

    padding: 0 !important;

    box-sizing: border-box !important;
}


/* CARTE */

.bureau-grid .bureau-card {
    display: block !important;

    width: 100% !important;

    margin: 0 !important;

    padding: 20px 15px !important;

    box-sizing: border-box !important;

    background: #ffffff !important;

    border-radius: 18px !important;

    border: 1px solid #e5e7eb !important;

    box-shadow: 0 8px 25px rgba(15, 23, 42, 0.08) !important;

    text-align: center !important;

    overflow: hidden !important;
}


/* PHOTO */

.bureau-grid .bureau-photo {
    display: flex !important;

    justify-content: center !important;

    align-items: center !important;

    margin-bottom: 15px !important;
}


.bureau-grid .bureau-photo img,
.bureau-grid .bureau-placeholder {
    width: 110px !important;

    height: 110px !important;

    object-fit: cover !important;

    border-radius: 50% !important;

    display: flex !important;

    align-items: center !important;

    justify-content: center !important;

    margin: 0 auto !important;
}


/* NOM */

.bureau-grid .bureau-card h3 {
    margin: 8px 0 !important;

    font-size: 18px !important;

    line-height: 1.3 !important;

    color: #1e3a8a !important;
}


/* POSTE */

.bureau-grid .bureau-poste {
    margin: 6px 0 !important;

    font-size: 14px !important;

    color: #64748b !important;
}


/* CONTACT */

.bureau-grid .bureau-contact {
    display: flex !important;

    flex-direction: column !important;

    gap: 5px !important;

    margin-top: 10px !important;

    font-size: 12px !important;

    color: #64748b !important;

    word-break: break-word !important;
}


/* =========================================================
   TABLETTE
   ========================================================= */

@media (max-width: 1000px) {

    .bureau-grid {
        grid-template-columns: repeat(3, minmax(0, 1fr)) !important;

        gap: 18px !important;
    }

}


/* =========================================================
   TÉLÉPHONE
   ========================================================= */

@media (max-width: 700px) {

    .bureau-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;

        gap: 12px !important;
    }


    .bureau-grid .bureau-card {
        padding: 15px 8px !important;
    }


    .bureau-grid .bureau-photo img,
    .bureau-grid .bureau-placeholder {
        width: 85px !important;

        height: 85px !important;
    }


    .bureau-grid .bureau-card h3 {
        font-size: 14px !important;
    }


    .bureau-grid .bureau-poste {
        font-size: 12px !important;
    }


    .bureau-grid .bureau-contact {
        font-size: 11px !important;
    }

}


/* =========================================================
   TRÈS PETIT TÉLÉPHONE
   ========================================================= */

@media (max-width: 400px) {

    .bureau-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr)) !important;

        gap: 8px !important;
    }


    .bureau-grid .bureau-photo img,
    .bureau-grid .bureau-placeholder {
        width: 70px !important;

        height: 70px !important;
    }

}
</style>


<section class="hero-background">

    <div class="container">

        <section class="section">

            <h2 class="section-title">
                🏛️ Bureau exécutif
            </h2>

            <p style="text-align:center;">
                Découvrez les membres du bureau exécutif
                de l’Amicale des Étudiants Ressortissants
                de Louga à Ziguinchor.
            </p>

        </section>


        <section class="section">

            <h2 class="section-title">
                Notre équipe dirigeante
            </h2>

            <?php if (empty($bureau)): ?>

                <div class="card" style="text-align:center;">
                    Aucun membre du bureau n’est actuellement enregistré.
                </div>

            <?php else: ?>

                <div class="bureau-grid">

                    <?php foreach ($bureau as $membre): ?>

                        <?php
                        $nom = trim($membre["nom"]);
                        $photo = trim((string) $membre["photo"]);
                        ?>

                        <article class="bureau-card">

                            <div class="bureau-photo">

                                <?php if (!empty($photo)): ?>

                                    <img
                                        src="<?= e($photo) ?>"
                                        alt="Photo de <?= e($nom) ?>"
                                    >

                                <?php else: ?>

                                    <div class="bureau-placeholder">
                                        <?= e(bureauInitiales($nom)) ?>
                                    </div>

                                <?php endif; ?>

                            </div>


                            <h3>
                                <?= e($nom) ?>
                            </h3>


                            <div class="bureau-poste">
                                <?= e($membre["poste"]) ?>
                            </div>


                            <?php if (
                                !empty($membre["telephone"]) ||
                                !empty($membre["email"])
                            ): ?>

                                <div class="bureau-contact">

                                    <?php if (!empty($membre["telephone"])): ?>

                                        <span>
                                            📞 <?= e($membre["telephone"]) ?>
                                        </span>

                                    <?php endif; ?>


                                    <?php if (!empty($membre["email"])): ?>

                                        <span>
                                            ✉️ <?= e($membre["email"]) ?>
                                        </span>

                                    <?php endif; ?>

                                </div>

                            <?php endif; ?>

                        </article>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

        </section>

    </div>

</section>


<?php require_once __DIR__ . "/includes/footer.php"; ?>