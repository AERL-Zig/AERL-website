<?php
require_once __DIR__ . "/config/site.php";


/*
|--------------------------------------------------------------------------
| ALBUM À AFFICHER
|--------------------------------------------------------------------------
|
| Sans album_id :
| → tous les albums sont affichés.
|
| Avec album_id :
| → uniquement l'album demandé est affiché.
|
*/

$albumId = null;

if (
    isset($_GET["album_id"]) &&
    ctype_digit($_GET["album_id"])
) {
    $albumId = (int) $_GET["album_id"];
}


/*
|--------------------------------------------------------------------------
| ALBUMS + INFORMATIONS DE L'ÉVÉNEMENT
|--------------------------------------------------------------------------
|
| Les informations suivantes sont récupérées automatiquement depuis
| la table evenements :
|
| - titre
| - date
| - heure
| - lieu
| - description
|
| L'album reste lié à l'événement grâce à evenement_id.
|--------------------------------------------------------------------------
*/

if ($albumId !== null) {

    $stmtAlbums = $pdo->prepare("
        SELECT
            a.id,
            a.titre,
            a.description AS album_description,
            a.evenement_id,

            e.titre AS evenement,
            e.description AS evenement_description,
            e.date_evenement,
            e.heure,
            e.lieu,
            e.image_couverture

        FROM albums a

        LEFT JOIN evenements e
            ON a.evenement_id = e.id

        WHERE a.id = :album_id

        ORDER BY a.id DESC
    ");

    $stmtAlbums->execute([
        ":album_id" => $albumId
    ]);

} else {

    $stmtAlbums = $pdo->query("
        SELECT
            a.id,
            a.titre,
            a.description AS album_description,
            a.evenement_id,

            e.titre AS evenement,
            e.description AS evenement_description,
            e.date_evenement,
            e.heure,
            e.lieu,
            e.image_couverture

        FROM albums a

        LEFT JOIN evenements e
            ON a.evenement_id = e.id

        ORDER BY a.id DESC
    ");
}

$albums = $stmtAlbums->fetchAll();


/*
|--------------------------------------------------------------------------
| PHOTOS
|--------------------------------------------------------------------------
*/

if ($albumId !== null) {

    $stmtPhotos = $pdo->prepare("
        SELECT
            g.id,
            g.album_id,
            g.photo,
            g.description,
            g.ordre

        FROM galerie g

        WHERE g.album_id = :album_id

        ORDER BY g.ordre ASC, g.id ASC
    ");

    $stmtPhotos->execute([
        ":album_id" => $albumId
    ]);

} else {

    $stmtPhotos = $pdo->query("
        SELECT
            g.id,
            g.album_id,
            g.photo,
            g.description,
            g.ordre

        FROM galerie g

        ORDER BY g.album_id DESC, g.ordre ASC, g.id ASC
    ");
}

$photos = $stmtPhotos->fetchAll();


/*
|--------------------------------------------------------------------------
| ORGANISATION DES PHOTOS PAR ALBUM
|--------------------------------------------------------------------------
*/

$photosParAlbum = [];

foreach ($photos as $photo) {

    $photosParAlbum[$photo["album_id"]][] = $photo;
}

?>

<?php require_once __DIR__ . "/includes/header.php"; ?>


<section class="section">

    <h2 class="section-title">
        🖼️ Galerie
    </h2>


    <p class="gallery-text">

        <?php if ($albumId !== null): ?>

            Photos de l'événement

        <?php else: ?>

            Quelques moments forts de notre amicale.

        <?php endif; ?>

    </p>


    <?php if (!empty($albums)): ?>


        <?php foreach ($albums as $album): ?>

            <div class="card">


                <!--
                |--------------------------------------------------------------------------
                | TITRE DE L'ALBUM
                |--------------------------------------------------------------------------
                -->

                <h2>
                    <?= e($album["titre"]) ?>
                </h2>


                <!--
                |--------------------------------------------------------------------------
                | INFORMATIONS DE L'ÉVÉNEMENT
                |--------------------------------------------------------------------------
                -->

                <?php if (!empty($album["evenement"])): ?>

                    <div class="event-info">

                        <h3>
                            <?= e($album["evenement"]) ?>
                        </h3>


                        <?php if (!empty($album["date_evenement"])): ?>

                            <p>
                                📅
                                <?= date(
                                    "d/m/Y",
                                    strtotime($album["date_evenement"])
                                ) ?>
                            </p>

                        <?php endif; ?>


                        <?php if (!empty($album["heure"])): ?>

                            <p>
                                🕐
                                <?= e(substr($album["heure"], 0, 5)) ?>
                            </p>

                        <?php endif; ?>


                        <?php if (!empty($album["lieu"])): ?>

                            <p>
                                📍
                                <?= e($album["lieu"]) ?>
                            </p>

                        <?php endif; ?>

                    </div>

                <?php endif; ?>


                <!--
                |--------------------------------------------------------------------------
                | DESCRIPTION DE L'ÉVÉNEMENT
                |--------------------------------------------------------------------------
                -->

                <?php if (!empty($album["evenement_description"])): ?>

                    <div class="event-description">

                        <h3>
                            À propos de l'événement
                        </h3>

                        <p>
                            <?= nl2br(e($album["evenement_description"])) ?>
                        </p>

                    </div>

                <?php endif; ?>


                <!--
                |--------------------------------------------------------------------------
                | DESCRIPTION DE L'ALBUM
                |--------------------------------------------------------------------------
                -->

                <?php if (!empty($album["album_description"])): ?>

                    <div class="album-description">

                        <h3>
                            À propos de l'album
                        </h3>

                        <p>
                            <?= nl2br(e($album["album_description"])) ?>
                        </p>

                    </div>

                <?php endif; ?>


                <!--
                |--------------------------------------------------------------------------
                | PHOTOS
                |--------------------------------------------------------------------------
                -->

                <?php if (!empty($photosParAlbum[$album["id"]])): ?>

                    <h3>
                        📸 Photos de l'événement
                    </h3>


                    <div class="gallery-grid">

                        <?php foreach ($photosParAlbum[$album["id"]] as $photo): ?>

                            <div class="gallery-card">

                                <img
                                    src="<?= e($photo["photo"]) ?>"
                                    alt="<?= e(
                                        !empty($photo["description"])
                                            ? $photo["description"]
                                            : $album["titre"]
                                    ) ?>"
                                >


                                <?php if (!empty($photo["description"])): ?>

                                    <p>
                                        <?= e($photo["description"]) ?>
                                    </p>

                                <?php endif; ?>

                            </div>

                        <?php endforeach; ?>

                    </div>


                <?php else: ?>

                    <p>
                        📷 Aucune photo dans cet album pour le moment.
                    </p>

                <?php endif; ?>


            </div>

        <?php endforeach; ?>


    <?php else: ?>


        <div class="card">

            <?php if ($albumId !== null): ?>

                <p>
                    Cet album n'existe pas ou a été supprimé.
                </p>


                <div class="section-more">

                    <a
                        href="gallery.php"
                        class="btn-en-savoir-plus"
                    >
                        ← Retour à la galerie
                    </a>

                </div>


            <?php else: ?>

                <p>
                    Aucun album disponible pour le moment.
                </p>

            <?php endif; ?>

        </div>


    <?php endif; ?>


    <?php if ($albumId !== null && !empty($albums)): ?>

        <div class="section-more">

            <a
                href="gallery.php"
                class="btn-en-savoir-plus"
            >
                ← Voir tous les albums
            </a>

        </div>

    <?php endif; ?>


</section>


<?php require_once __DIR__ . "/includes/footer.php"; ?>