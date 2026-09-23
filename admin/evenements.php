<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

try {

    $sql = "SELECT
                e.id,
                e.titre,
                e.description,
                e.publie,
                c.nom AS categorie

            FROM evenements e

            INNER JOIN categories_evenements c
                ON e.categorie_id = c.id

            ORDER BY e.id DESC";

    $stmt = $pdo->query($sql);

    $evenements = $stmt->fetchAll();

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement des événements : "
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

    <title>Gestion des événements - AERL</title>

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
            max-width: 1250px;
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
            padding: 9px 13px;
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
        minmax(320px, 1fr)
    );
    gap: 30px;
    align-items: start;
}

.card {
    width: 100%;
    background: white;
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0,0,0,0.08);
}

.cover {
    width: 100%;
    height: auto !important;
    max-height: 450px;
    object-fit: contain !important;
    object-position: center;
    display: block;
    background: #f3f4f6;
}

.card:hover .cover {
    transform: none !important;
    scale: 1 !important;
}

       .no-image {
    width: 100%;
    height: 220px;
    background: #e5e7eb;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #6b7280;
}
        .content {
            padding: 20px;
        }

        .category {
            display: inline-block;
            background: #ede9fe;
            color: #6d28d9;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .content h3 {
            margin-bottom: 10px;
            color: #111827;
        }

        .description {
            color: #6b7280;
            line-height: 1.5;
            margin-bottom: 15px;
        }

        /*
        |--------------------------------------------------------------------------
        | STATUT
        |--------------------------------------------------------------------------
        */

        .status {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .published {
            background: #dcfce7;
            color: #166534;
        }

        .not-published {
            background: #fee2e2;
            color: #991b1b;
        }

        /*
        |--------------------------------------------------------------------------
        | ACTIONS
        |--------------------------------------------------------------------------
        */

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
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

        /*
        |--------------------------------------------------------------------------
        | MESSAGE AUCUN ÉVÉNEMENT
        |--------------------------------------------------------------------------
        */

        .empty {
            background: white;
            padding: 50px;
            text-align: center;
            border-radius: 14px;
            color: #6b7280;
        }

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE
        |--------------------------------------------------------------------------
        */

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
        Gestion des événements
    </h1>

    <a
        href="dashboard.php"
        class="back"
    >
        ← Retour au tableau de bord
    </a>

</div>


<div class="container">


    <!--
    |--------------------------------------------------------------------------
    | TITRE + BOUTON AJOUTER
    |--------------------------------------------------------------------------
    -->

    <div class="top">

        <h2>
            Événements de l'AERL
        </h2>

        <a
            href="ajouter_evenement.php"
            class="btn add"
        >
            + Ajouter un événement
        </a>

    </div>


    <?php if (count($evenements) > 0): ?>


        <div class="grid">


            <?php foreach ($evenements as $evenement): ?>


                <div class="card">


                    <!--
                    |--------------------------------------------------------------------------
                    | IMAGE
                    |--------------------------------------------------------------------------
                    -->

                    <?php if (!empty($evenement["image_couverture"])): ?>

                        <img
                            src="<?= htmlspecialchars($evenement["image_couverture"]) ?>"
                            alt="<?= htmlspecialchars($evenement["titre"]) ?>"
                            class="cover"
                        >

                    <?php else: ?>

                        <div class="no-image">
                            Aucune image
                        </div>

                    <?php endif; ?>


                    <div class="content">


                        <!--
                        |--------------------------------------------------------------------------
                        | CATÉGORIE
                        |--------------------------------------------------------------------------
                        -->

                        <span class="category">

                            <?= htmlspecialchars(
                                $evenement["categorie"]
                            ) ?>

                        </span>


                        <!--
                        |--------------------------------------------------------------------------
                        | TITRE
                        |--------------------------------------------------------------------------
                        -->

                        <h3>

                            <?= htmlspecialchars(
                                $evenement["titre"]
                            ) ?>

                        </h3>


                        <!--
                        |--------------------------------------------------------------------------
                        | DESCRIPTION
                        |--------------------------------------------------------------------------
                        -->

                        <?php if (!empty($evenement["description"])): ?>

                            <p class="description">

                                <?= htmlspecialchars(
                                    mb_strimwidth(
                                        $evenement["description"],
                                        0,
                                        140,
                                        "..."
                                    )
                                ) ?>

                            </p>

                        <?php endif; ?>


                        <!--
                        |--------------------------------------------------------------------------
                        | STATUT
                        |--------------------------------------------------------------------------
                        -->

                        <?php if ($evenement["publie"]): ?>

                            <span class="status published">
                                Publié
                            </span>

                        <?php else: ?>

                            <span class="status not-published">
                                Non publié
                            </span>

                        <?php endif; ?>


                        <!--
                        |--------------------------------------------------------------------------
                        | ACTIONS
                        |--------------------------------------------------------------------------
                        -->

                        <div class="actions">

                            <a
                                href="modifier_evenement.php?id=<?= (int) $evenement["id"] ?>"
                                class="btn edit"
                            >
                                Modifier
                            </a>


                            <a
                                href="supprimer_evenement.php?id=<?= (int) $evenement["id"] ?>"
                                class="btn delete"
                                onclick="return confirm('Voulez-vous vraiment supprimer cet événement ?');"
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
                Aucun événement
            </h3>

            <p>
                Aucun événement n'est actuellement enregistré.
            </p>

            <br>

            <a
                href="ajouter_evenement.php"
                class="btn add"
            >
                + Ajouter le premier événement
            </a>

        </div>


    <?php endif; ?>


</div>


</body>

</html>