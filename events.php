<?php
require_once __DIR__ . "/config/site.php";

/*
|--------------------------------------------------------------------------
| Récupération des événements publiés
|--------------------------------------------------------------------------
*/
$stmtEvents = $pdo->query("
    SELECT
        e.id,
        e.titre,
        e.description,
        c.nom AS categorie
    FROM evenements e
    LEFT JOIN categories_evenements c
        ON e.categorie_id = c.id
    WHERE e.publie = TRUE
    ORDER BY e.date_evenement ASC, e.heure ASC, e.id ASC
");

$events = $stmtEvents->fetchAll();
?>

<?php require_once __DIR__ . "/includes/header.php"; ?>

<section class="events-hero">
    <h2>Moments de partage, solidarité et réussite</h2>
</section>

<section class="section">

    <h2 class="section-title">📅 Nos événements</h2>

    <p class="gallery-text">
        Découvrez les activités, rencontres et moments forts
        de notre amicale.
    </p>

    <?php if (!empty($events)): ?>

        <div class="events-section">

            <?php foreach ($events as $event): ?>

                <article class="event-card">


                    <div class="event-content">

                        <?php if (!empty($event["categorie"])): ?>

                            <p class="event-category">
                                <?= e($event["categorie"]) ?>
                            </p>

                        <?php endif; ?>

                        <h3>
                            <?= e($event["titre"]) ?>
                        </h3>

                        <?php if (!empty($event["description"])): ?>

                            <div class="event-description">

                                <p>
                                    <?= nl2br(e($event["description"])) ?>
                                </p>

                            </div>

                        <?php endif; ?>

                        <!--
                        |--------------------------------------------------------------------------
                        | Lien vers l'album de l'événement
                        |--------------------------------------------------------------------------
                        -->

                        <?php
                        $stmtAlbum = $pdo->prepare("
                            SELECT id
                            FROM albums
                            WHERE evenement_id = ?
                            ORDER BY id DESC
                            LIMIT 1
                        ");

                        $stmtAlbum->execute([$event["id"]]);

                        $album = $stmtAlbum->fetch();
                        ?>

                        <div class="event-gallery-link">

                            <?php if ($album): ?>

                                <a
                                    href="gallery.php?album_id=<?= (int) $album["id"] ?>"
                                    class="btn-en-savoir-plus"
                                >
                                    📸 Voir les photos
                                </a>

                            <?php else: ?>

                                <span class="event-no-album">
                                    📷 Photos à venir
                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </article>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="card">

            <p>
                Aucun événement publié pour le moment.
            </p>

        </div>

    <?php endif; ?>

</section>

<?php require_once __DIR__ . "/includes/footer.php"; ?>