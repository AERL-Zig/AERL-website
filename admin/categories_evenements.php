<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

try {

    $sql = "SELECT *
            FROM categories_evenements
            ORDER BY nom ASC";

    $stmt = $pdo->query($sql);

    $categories = $stmt->fetchAll();

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement des catégories : "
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

    <title>Catégories des événements - AERL</title>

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
            width: 90%;
            max-width: 1000px;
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

        .table-box {
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 15px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
        }

        th {
            background: #f9fafb;
            color: #374151;
        }

        tr:hover {
            background: #f9fafb;
        }

        .actions {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .edit {
            background: #2563eb;
        }

        .delete {
            background: #dc2626;
        }

        .empty {
            padding: 45px;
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

            .table-box {
                overflow-x: auto;
            }

        }

    </style>

</head>

<body>


<div class="header">

    <h1>
        Catégories des événements
    </h1>

    <a
        href="evenements.php"
        class="back"
    >
        ← Retour aux événements
    </a>

</div>


<div class="container">

    <div class="top">

        <h2>
            Catégories disponibles
        </h2>

        <a
            href="ajouter_categorie_evenement.php"
            class="btn add"
        >
            + Ajouter une catégorie
        </a>

    </div>


    <?php if (count($categories) > 0): ?>

        <div class="table-box">

            <table>

                <thead>

                    <tr>

                        <th>
                            #
                        </th>

                        <th>
                            Nom
                        </th>

                        <th>
                            Description
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>

                    <?php foreach ($categories as $categorie): ?>

                        <tr>

                            <td>
                                <?= $categorie["id"] ?>
                            </td>

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $categorie["nom"]
                                    ) ?>
                                </strong>

                            </td>

                            <td>

                                <?= !empty($categorie["description"])
                                    ? htmlspecialchars(
                                        $categorie["description"]
                                    )
                                    : "-"
                                ?>

                            </td>

                            <td>

                                <div class="actions">

                                    <a
                                        href="modifier_categorie_evenement.php?id=<?= $categorie["id"] ?>"
                                        class="btn edit"
                                    >
                                        Modifier
                                    </a>

                                    <a
                                        href="supprimer_categorie_evenement.php?id=<?= $categorie["id"] ?>"
                                        class="btn delete"
                                        onclick="return confirm('Voulez-vous vraiment supprimer cette catégorie ?');"
                                    >
                                        Supprimer
                                    </a>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="table-box">

            <div class="empty">

                <h3>
                    Aucune catégorie
                </h3>

                <p>
                    Aucune catégorie d'événement n'est enregistrée.
                </p>

            </div>

        </div>

    <?php endif; ?>

</div>

</body>

</html>