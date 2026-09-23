<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$album_id = $_GET["id"] ?? null;

if (!$album_id || !is_numeric($album_id)) {
    header("Location: albums.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Récupérer l'album
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT
                id,
                titre,
                description,
                created_at
            FROM albums
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $album_id
    ]);

    $album = $stmt->fetch();

    if (!$album) {
        header("Location: albums.php");
        exit;
    }

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement de l'album : "
        . $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Récupérer les photos
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT *
            FROM galerie
            WHERE album_id = :album_id
            ORDER BY ordre ASC, id ASC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":album_id" => $album_id
    ]);

    $photos = $stmt->fetchAll();

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement des photos : "
        . $e->getMessage()
    );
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
        Photos - <?= htmlspecialchars($album["titre"]) ?> - AERL
    </title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
            color: #1f2937;
        }

        .header {
            background: #0f766e;
            color: white;
            padding: 20px 30px;

            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header h1 {
            font-size: 24px;
        }

        .back {
            color: white;
            text-decoration: none;
            background: rgba(255,255,255,0.15);
            padding: 10px 15px;
            border-radius: 8px;
        }

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .album-info {
            margin-bottom: 25px;
        }

        .album-info h2 {
            color: #0f766e;
            margin-bottom: 8px;
        }

        .album-info p {
            color: #6b7280;
            margin-bottom: 5px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            padding: 8px 12px;
            border-radius: 7px;
            color: white;
            font-weight: bold;
            font-size: 13px;
            cursor: pointer;
        }

        .add {
            background: #0f766e;
            padding: 11px 17px;
            font-size: 14px;
        }

        .add:hover {
            background: #115e59;
        }

        .delete {
            background: #dc2626;
        }

        .delete:hover {
            background: #b91c1c;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(240px, 1fr)
            );
            gap: 20px;
        }

        .photo-card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .photo {
            width: 100%;
            height: 230px;
            object-fit: contain;
            display: block;
            background: #e5e7eb;
             padding: 8px;
        }

        .photo-content {
            padding: 15px;
        }

        .photo-description {
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 12px;
            min-height: 22px;
        }

        .actions {
            display: flex;
            justify-content: flex-end;
        }

        .empty {
            background: white;
            padding: 50px;
            border-radius: 14px;
            text-align: center;
            color: #6b7280;
        }

        @media (max-width: 700px) {

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .top {
                flex-direction: column;
                align-items: stretch;
            }

            .add {
                text-align: center;
            }

        }

    </style>

</head>

<body>


<div class="header">

    <h1>
        Photos de l'album
    </h1>

    <a
        href="albums.php"
        class="back"
    >
        ← Retour aux albums
    </a>

</div>


<div class="container">


    <div class="album-info">

        <h2>
            <?= htmlspecialchars($album["titre"]) ?>
        </h2>


        <?php if (!empty($album["description"])): ?>

            <p>
                <?= htmlspecialchars($album["description"]) ?>
            </p>

        <?php endif; ?>

    </div>


    <div class="top">

        <h3>
            Photos (<?= count($photos) ?>)
        </h3>

        <a
            href="ajouter_photo.php?album_id=<?= $album_id ?>"
            class="btn add"
        >
            + Ajouter une photo
        </a>

    </div>


    <?php if (count($photos) > 0): ?>

        <div class="grid">

            <?php foreach ($photos as $photo): ?>

                <div class="photo-card">


                    <img
                        src="../<?= htmlspecialchars($photo["photo"]) ?>"
                        alt="Photo de l'album"
                        class="photo"
                    >


                    <div class="photo-content">

                        <p class="photo-description">

                            <?php if (!empty($photo["description"])): ?>

                                <?= htmlspecialchars(
                                    $photo["description"]
                                ) ?>

                            <?php else: ?>

                                Aucune description.

                            <?php endif; ?>

                        </p>


                        <div class="actions">

                            <a
                                href="supprimer_photo.php?id=<?= $photo["id"] ?>&album_id=<?= $album_id ?>"
                                class="btn delete"
                                onclick="return confirm('Voulez-vous vraiment supprimer cette photo ?');"
                            >
                                Supprimer
                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">

            <h3>
                Aucune photo
            </h3>

            <p>
                Cet album ne contient encore aucune photo.
            </p>

        </div>

    <?php endif; ?>


</div>

</body>

</html>