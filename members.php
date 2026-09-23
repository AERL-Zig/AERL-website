<?php

require_once __DIR__ . "/config/site.php";

/*
|--------------------------------------------------------------------------
| BUREAU EXÉCUTIF
|--------------------------------------------------------------------------
*/

$stmtBureau = $pdo->query("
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

$bureau = $stmtBureau->fetchAll();


/*
|--------------------------------------------------------------------------
| COMMISSIONS
|--------------------------------------------------------------------------
*/

$stmtCommissions = $pdo->query("
    SELECT
        id,
        nom,
        description,
        icone,
        couleur
    FROM commissions
    ORDER BY id ASC
");

$commissions = $stmtCommissions->fetchAll();


/*
|--------------------------------------------------------------------------
| MEMBRES DES COMMISSIONS
|--------------------------------------------------------------------------
*/

$stmtResponsables = $pdo->query("
    SELECT
        mc.id,
        mc.commission_id,
        mc.nom,
        mc.fonction,
        mc.photo,
        mc.telephone,
        mc.email,
        c.nom AS commission_nom
    FROM membres_commission mc
    INNER JOIN commissions c
        ON mc.commission_id = c.id
    ORDER BY c.id ASC, mc.id ASC
");

$responsables = $stmtResponsables->fetchAll();

?>

<?php require_once __DIR__ . "/includes/header.php"; ?>


<style>

/* ============================================================
   BUREAU EXÉCUTIF - GRILLE DES MEMBRES
============================================================ */

.presidents-dynamic {
    display: grid;

    /* 4 cartes par ligne sur ordinateur */
    grid-template-columns: repeat(4, minmax(0, 1fr));

    /* Espace entre les cartes */
    column-gap: 24px;
    row-gap: 24px;

    width: 100%;

    margin-top: 25px;
    margin-bottom: 45px;
}


/* ============================================================
   CARTE D'UN MEMBRE
============================================================ */

.pres-card {
    width: 100%;
    min-width: 0;

    background: #ffffff;

    border-radius: 14px;

    padding: 22px 16px;

    text-align: center;

    border: 1px solid #e5e7eb;

    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);

    display: flex;
    flex-direction: column;
    align-items: center;

    overflow: hidden;

    transition:
        transform 0.2s ease,
        box-shadow 0.2s ease;
}


/* Effet au passage de la souris */

.pres-card:hover {
    transform: translateY(-4px);

    box-shadow:
        0 8px 22px rgba(0, 0, 0, 0.12);
}


/* ============================================================
   PHOTO DU MEMBRE
============================================================ */

.pres-card img {
    width: 135px;
    height: 135px;

    border-radius: 50%;

    object-fit: cover;
    object-position: center;

    display: block;

    margin: 0 auto 15px auto;

    border: 4px solid #ffffff;

    box-shadow:
        0 4px 12px rgba(0, 0, 0, 0.15);

    background: #e5e7eb;
}


/* ============================================================
   AVATAR SI LE MEMBRE N'A PAS DE PHOTO
============================================================ */

.pres-card .avatar {
    width: 135px;
    height: 135px;

    border-radius: 50%;

    display: flex;

    align-items: center;
    justify-content: center;

    margin: 0 auto 15px auto;

    background: #e0edff;

    color: #2563eb;

    font-size: 36px;

    font-weight: bold;

    border: 4px solid #ffffff;

    box-shadow:
        0 4px 12px rgba(0, 0, 0, 0.12);
}


/* ============================================================
   NOM
============================================================ */

.pres-card h3 {
    width: 100%;

    margin: 4px 0 7px 0;

    color: #111827;

    font-size: 18px;

    line-height: 1.3;

    word-break: break-word;
}


/* ============================================================
   POSTE
============================================================ */

.pres-card p {
    width: 100%;

    margin: 5px 0;

    color: #4b5563;

    font-size: 13px;

    line-height: 1.45;

    word-break: break-word;
}


/* Poste en évidence */

.pres-card p strong {
    color: #2563eb;
}


/* ============================================================
   TABLETTE
   2 CARTES PAR LIGNE
============================================================ */

@media (max-width: 1100px) {

    .presidents-dynamic {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        column-gap: 18px;
        row-gap: 18px;

    }


    .pres-card {

        padding: 20px 15px;

    }


    .pres-card img,
    .pres-card .avatar {

        width: 120px;
        height: 120px;

    }


    .pres-card .avatar {

        font-size: 32px;

    }

}


/* ============================================================
   TÉLÉPHONE
   2 CARTES PAR LIGNE
============================================================ */

@media (max-width: 700px) {

    .presidents-dynamic {

        /* Toujours 2 cartes */
        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        /* Petit espace entre les cartes */
        column-gap: 12px;
        row-gap: 12px;

        margin-top: 20px;

        margin-bottom: 35px;

    }


    .pres-card {

        padding: 15px 9px;

        border-radius: 12px;

    }


    .pres-card img,
    .pres-card .avatar {

        width: 90px;
        height: 90px;

        margin-bottom: 10px;

    }


    .pres-card .avatar {

        font-size: 25px;

    }


    .pres-card h3 {

        font-size: 15px;

        line-height: 1.25;

        margin: 3px 0 6px 0;

    }


    .pres-card p {

        font-size: 11px;

        line-height: 1.35;

        margin: 4px 0;

    }

}


/* ============================================================
   TRÈS PETIT TÉLÉPHONE
   2 CARTES PAR LIGNE
============================================================ */

@media (max-width: 400px) {

    .presidents-dynamic {

        grid-template-columns:
            repeat(2, minmax(0, 1fr));

        column-gap: 8px;
        row-gap: 8px;

    }


    .pres-card {

        padding: 12px 7px;

        border-radius: 10px;

    }


    .pres-card img,
    .pres-card .avatar {

        width: 75px;
        height: 75px;

        margin-bottom: 8px;

    }


    .pres-card .avatar {

        font-size: 21px;

    }


    .pres-card h3 {

        font-size: 13px;

        line-height: 1.2;

        margin: 2px 0 5px 0;

    }


    .pres-card p {

        font-size: 10px;

        line-height: 1.3;

        margin: 3px 0;

    }

}


/* ============================================================
   INFORMATIONS TÉLÉPHONE / EMAIL
============================================================ */

.pres-card p {

    margin: 6px 0;

    font-size: 13px;

    line-height: 1.5;

    color: #4b5563;

    word-break: break-word;

}


/* ============================================================
   COMMISSIONS
============================================================ */

.values-grid {

    display: grid;

    grid-template-columns: repeat(4, minmax(0, 1fr));

    gap: 25px;

    width: 100%;

    margin-top: 25px;

    margin-bottom: 50px;

}


.value-card {

    background: #ffffff;

    border-radius: 16px;

    padding: 25px;

    box-shadow: 0 5px 18px rgba(0, 0, 0, 0.08);

    border: 1px solid #e5e7eb;

    text-align: center;

    transition:
        transform 0.25s ease,
        box-shadow 0.25s ease;

}


.value-card:hover {

    transform: translateY(-4px);

    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12);

}


.value-card .icon {

    width: 65px;

    height: 65px;

    margin: 0 auto 15px auto;

    border-radius: 50%;

    display: flex;

    align-items: center;

    justify-content: center;

    background: #eff6ff;

    color: #2563eb;

    font-size: 25px;

}


.value-card h3 {

    margin: 8px 0 10px 0;

    color: #111827;

    font-size: 18px;

}


.value-card p {

    margin: 0;

    color: #6b7280;

    font-size: 14px;

    line-height: 1.6;

}


/* ============================================================
   RESPONSABLES DES COMMISSIONS
============================================================ */

.responsables-section {

    margin-top: 20px;

}


/* ============================================================
   TABLETTE
   2 CARTES PAR LIGNE
============================================================ */

@media (max-width: 1100px) {

    .presidents-dynamic {

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 22px;

    }


    .values-grid {

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 22px;

    }

}


/* ============================================================
   PETITE TABLETTE
============================================================ */

@media (max-width: 700px) {

    .presidents-dynamic {

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 12px;

    }


    .pres-card {

        padding: 15px 10px;

        border-radius: 12px;

    }


    .pres-card img,
    .pres-card .avatar {

        width: 90px;

        height: 90px;

        margin-bottom: 10px;

    }


    .pres-card .avatar {

        font-size: 26px;

    }


    .pres-card h3 {

        font-size: 15px;

        margin: 3px 0 6px 0;

    }


    .pres-card p {

        font-size: 11px;

        margin: 4px 0;

        line-height: 1.4;

    }

}


/* ============================================================
   TÉLÉPHONE
============================================================ */

@media (max-width: 400px) {

    .presidents-dynamic {

        grid-template-columns: repeat(2, minmax(0, 1fr));

        gap: 10px;

    }


    .pres-card {

        padding: 12px 8px;

    }


    .pres-card img,
    .pres-card .avatar {

        width: 75px;

        height: 75px;

    }


    .pres-card .avatar {

        font-size: 22px;

    }


    .pres-card h3 {

        font-size: 14px;

    }


    .pres-card p {

        font-size: 10px;

    }

}

</style>


<section class="section members-page">

    <h2 class="section-title">
        👥 Membres de l'Amicale
    </h2>

    <p class="gallery-text">
        Découvrez le bureau exécutif et les différentes commissions de l'AERL.
    </p>


    <!-- =====================================================
         BUREAU EXÉCUTIF
    ====================================================== -->

    <h2 class="section-title">
        🏛️ Bureau Exécutif
    </h2>


    <?php if (!empty($bureau)): ?>

        <div class="presidents-dynamic">

            <?php foreach ($bureau as $membre): ?>

                <div class="pres-card">


                    <!-- PHOTO -->

                    <?php if (!empty($membre["photo"])): ?>

                        <img
                            src="<?= e($membre["photo"]) ?>"
                            alt="<?= e($membre["nom"]) ?>"
                        >

                    <?php else: ?>

                        <div class="avatar">

                            <?php

                            $parts = explode(
                                " ",
                                trim($membre["nom"])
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


                    <!-- NOM -->

                    <h3>

                        <?= e($membre["nom"]) ?>

                    </h3>


                    <!-- POSTE -->

                    <p>

                        <strong>

                            <?= e($membre["poste"]) ?>

                        </strong>

                    </p>


                    <!-- TÉLÉPHONE -->

                    <?php if (!empty($membre["telephone"])): ?>

                        <p>

                            📞 <?= e($membre["telephone"]) ?>

                        </p>

                    <?php endif; ?>


                    <!-- EMAIL -->

                    <?php if (!empty($membre["email"])): ?>

                        <p>

                            📧 <?= e($membre["email"]) ?>

                        </p>

                    <?php endif; ?>


                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="card">

            <p>
                Aucun membre du bureau n'est enregistré pour le moment.
            </p>

        </div>

    <?php endif; ?>


    <!-- =====================================================
         COMMISSIONS
    ====================================================== -->

    <h2 class="section-title">

        🧩 Nos Commissions

    </h2>


    <?php if (!empty($commissions)): ?>

        <div class="values-grid">

            <?php foreach ($commissions as $commission): ?>

                <div class="value-card">


                    <?php if (!empty($commission["icone"])): ?>

                        <div class="icon">

                            <i class="<?= e($commission["icone"]) ?>"></i>

                        </div>

                    <?php else: ?>

                        <div class="icon">

                            🧩

                        </div>

                    <?php endif; ?>


                    <h3>

                        <?= e($commission["nom"]) ?>

                    </h3>


                    <?php if (!empty($commission["description"])): ?>

                        <p>

                            <?= e($commission["description"]) ?>

                        </p>

                    <?php endif; ?>


                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="card">

            <p>

                Aucune commission enregistrée pour le moment.

            </p>

        </div>

    <?php endif; ?>


    <!-- =====================================================
         RESPONSABLES DES COMMISSIONS
    ====================================================== -->

    <?php if (!empty($responsables)): ?>

        <h2 class="section-title">

            👤 Responsables des commissions

        </h2>


        <div class="presidents-dynamic">

            <?php foreach ($responsables as $responsable): ?>

                <div class="pres-card">


                    <?php if (!empty($responsable["photo"])): ?>

                        <img
                            src="<?= e($responsable["photo"]) ?>"
                            alt="<?= e($responsable["nom"]) ?>"
                        >

                    <?php else: ?>

                        <div class="avatar">

                            <?php

                            $parts = explode(
                                " ",
                                trim($responsable["nom"])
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


                    <h3>

                        <?= e($responsable["nom"]) ?>

                    </h3>


                    <p>

                        <?= e($responsable["fonction"]) ?>

                    </p>


                    <p>

                        <strong>

                            <?= e($responsable["commission_nom"]) ?>

                        </strong>

                    </p>


                    <?php if (!empty($responsable["telephone"])): ?>

                        <p>

                            📞 <?= e($responsable["telephone"]) ?>

                        </p>

                    <?php endif; ?>


                    <?php if (!empty($responsable["email"])): ?>

                        <p>

                            📧 <?= e($responsable["email"]) ?>

                        </p>

                    <?php endif; ?>


                </div>

            <?php endforeach; ?>

        </div>

    <?php endif; ?>


</section>


<?php require_once __DIR__ . "/includes/footer.php"; ?>