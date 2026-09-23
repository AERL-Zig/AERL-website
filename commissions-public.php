<?php
require_once __DIR__ . '/config/site.php';

/* =========================================================
   RÉCUPÉRATION DES COMMISSIONS
   ========================================================= */

$stmt = $pdo->query("
    SELECT
        id,
        nom,
        description,
        couleur
    FROM commissions
    ORDER BY id ASC
");

$commissions = $stmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
   RÉCUPÉRATION DES MEMBRES
   ========================================================= */

$membersStmt = $pdo->query("
    SELECT
        id,
        commission_id,
        nom,
        fonction
    FROM membres_commission
    ORDER BY commission_id ASC, id ASC
");

$members = $membersStmt->fetchAll(PDO::FETCH_ASSOC);


/* =========================================================
   ORGANISATION DES MEMBRES PAR COMMISSION
   ========================================================= */

$membersByCommission = [];

foreach ($members as $member) {

    $membersByCommission[$member['commission_id']][] = $member;

}


/* =========================================================
   COULEURS PAR DÉFAUT
   ========================================================= */

$defaultColors = [
    '#2563eb', // Bleu
    '#16a34a', // Vert
    '#f97316', // Orange
    '#7c3aed', // Violet
    '#0891b2', // Cyan
    '#e11d48'  // Rose
];


/* =========================================================
   HEADER
   ========================================================= */

require_once __DIR__ . '/includes/header.php';
?>


<section class="hero-background">

    <div class="container public-container">


        <!-- TITRE DE LA PAGE -->

        <div class="commission-page-title">

            <h1>Nos Commissions</h1>

            <p>
                Découvrez les différentes commissions qui participent
                au fonctionnement et aux activités de l'AERL.
            </p>

        </div>


        <?php if (!empty($commissions)): ?>


            <!-- =================================================
                 GRILLE DES COMMISSIONS
                 ================================================= -->

            <div class="commissions-grid">


                <?php foreach ($commissions as $index => $commission): ?>


                    <?php

                    /*
                     * Si une couleur est enregistrée
                     * dans la base de données, on l'utilise.
                     *
                     * Sinon, on utilise une couleur par défaut.
                     */

                    $commissionColor = !empty($commission['couleur'])
                        ? $commission['couleur']
                        : $defaultColors[
                            $index % count($defaultColors)
                        ];


                    /*
                     * Membres de cette commission
                     */

                    $commissionMembers =
                        $membersByCommission[$commission['id']] ?? [];

                    ?>


                    <!-- =================================================
                         CARTE COMMISSION
                         ================================================= -->

                    <article
                        class="commission-card"
                        style="--commission-color: <?= e($commissionColor) ?>;"
                    >


                        <!-- EN-TÊTE -->

                        <div class="commission-header">

                            <h2>
                                <?= e($commission['nom']) ?>
                            </h2>


                            <?php if (!empty($commission['description'])): ?>

                                <p>
                                    <?= e($commission['description']) ?>
                                </p>

                            <?php endif; ?>

                        </div>


                        <!-- CONTENU -->

                        <div class="commission-content">


                            <h3>
                                Membres de la commission
                            </h3>


                            <?php if (!empty($commissionMembers)): ?>


                                <div class="commission-members">


                                    <?php foreach ($commissionMembers as $member): ?>


                                        <div class="commission-member">


                                            <strong>
                                                <?= e($member['nom']) ?>
                                            </strong>


                                            <?php if (!empty($member['fonction'])): ?>

                                                <span>
                                                    <?= e($member['fonction']) ?>
                                                </span>

                                            <?php endif; ?>


                                        </div>


                                    <?php endforeach; ?>


                                </div>


                            <?php else: ?>


                                <p class="commission-no-member">
                                    Aucun membre enregistré pour cette commission.
                                </p>


                            <?php endif; ?>


                        </div>


                    </article>


                <?php endforeach; ?>


            </div>


        <?php else: ?>


            <div class="public-empty">

                <p>
                    Aucune commission n'est actuellement disponible.
                </p>

            </div>


        <?php endif; ?>


    </div>

</section>


<?php
require_once __DIR__ . '/includes/footer.php';
?>