<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

try {

    $sql = "SELECT
                a.id,
                a.titre,
                a.description,
                a.created_at,
                a.evenement_id,
                e.titre AS evenement_titre
            FROM albums a
            LEFT JOIN evenements e
                ON a.evenement_id = e.id
            ORDER BY a.created_at DESC";

    $stmt = $pdo->query($sql);

    $albums = $stmt->fetchAll();

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement des albums : "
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

    <title>Galerie - AERL</title>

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

        .back:hover {
            background: rgba(255,255,255,0.25);
        }

        .container {
            width: 92%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .top h2 {
            color: #111827;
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

        .grid {
            display: grid;
            grid-template-columns: repeat(
                auto-fit,
                minmax(280px, 1fr)
            );
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .icon {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            background: #ccfbf1;
            color: #0f766e;

            display: flex;
            justify-content: center;
            align-items: center;

            font-size: 26px;
            margin-bottom: 15px;
        }

        .card h3 {
            color: #111827;
            margin-bottom: 10px;
        }

        .description {
            color: #6b7280;
            line-height: 1.5;
            min-height: 45px;
            margin-bottom: 18px;
        }

        .evenement {
            background: #eff6ff;
            color: #1e3a8a;
            padding: 9px 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .date {
            color: #6b7280;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .photos {
            background: #7c3aed;
        }

        .photos:hover {
            background: #6d28d9;
        }

        .edit {
            background: #2563eb;
        }

        .edit:hover {
            background: #1d4ed8;
        }

        .delete {
            background: #dc2626;
        }

        .delete:hover {
            background: #b91c1c;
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
        Galerie de l'AERL
    </h1>

    <a
        href="dashboard.php"
        class="back"
    >
        ← Retour au tableau de bord
    </a>

</div>


<div class="container">

    <div class="top">

        <h2>
            Albums photos
        </h2>

        <a
            href="ajouter_album.php"
            class="btn add"
        >
            + Créer un album
        </a>

    </div>


    <?php if (count($albums) > 0): ?>

        <div class="grid">

            <?php foreach ($albums as $album): ?>

                <div class="card">

                    <div class="icon">
                        📸
                    </div>


                    <h3>
                        <?= htmlspecialchars(
                            $album["titre"]
                        ) ?>
                    </h3>


                    <p class="description">

                        <?php if (!empty($album["description"])): ?>

                            <?= htmlspecialchars(
                                $album["description"]
                            ) ?>

                        <?php else: ?>

                            Aucune description.

                        <?php endif; ?>

                    </p>


                    <?php if (!empty($album["evenement_titre"])): ?>

                        <div class="evenement">

                            📅 Événement :
                            <strong>
                                <?= htmlspecialchars(
                                    $album["evenement_titre"]
                                ) ?>
                            </strong>

                        </div>

                    <?php endif; ?>


                    <div class="date">

                        Créé le

                        <?= date(
                            "d/m/Y",
                            strtotime($album["created_at"])
                        ) ?>

                    </div>


                    <div class="actions">

                        <a
                            href="photos_album.php?id=<?= $album["id"] ?>"
                            class="btn photos"
                        >
                            Photos
                        </a>


                        <a
                            href="modifier_album.php?id=<?= $album["id"] ?>"
                            class="btn edit"
                        >
                            Modifier
                        </a>


                        <a
                            href="supprimer_album.php?id=<?= $album["id"] ?>"
                            class="btn delete"
                            onclick="return confirm(
                                'Voulez-vous vraiment supprimer cet album ? Toutes ses photos seront également supprimées.'
                            );"
                        >
                            Supprimer
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">

            <h3>
                Aucun album
            </h3>

            <p>
                Aucun album photo n'est actuellement enregistré.
            </p>

        </div>

    <?php endif; ?>

</div>

</body>

</html>