<?php

session_start();

require_once "../config/database.php";


// Vérifier la connexion
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


// Récupérer les présidents
try {

    $sql = "SELECT *
            FROM presidents
            ORDER BY ordre ASC, mandat_debut ASC";

    $stmt = $pdo->query($sql);

    $presidents = $stmt->fetchAll();

} catch (PDOException $e) {

    die(
        "Erreur lors de la récupération des présidents : "
        . $e->getMessage()
    );

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Présidents - AERL</title>


    <style>

        * {
            box-sizing: border-box;
        }

        body {

            margin: 0;

            font-family: Arial, sans-serif;

            background: #f4f7fb;

            color: #1f2937;

        }


        .container {

            max-width: 1200px;

            margin: 40px auto;

            padding: 0 20px;

        }


        .header {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 25px;

            gap: 15px;

        }


        h1 {

            margin: 0;

            font-size: 28px;

        }


        .subtitle {

            color: #6b7280;

            margin-top: 6px;

        }


        .btn {

            display: inline-block;

            padding: 11px 18px;

            border-radius: 8px;

            text-decoration: none;

            border: none;

            cursor: pointer;

            font-size: 14px;

        }


        .btn-primary {

            background: #2563eb;

            color: white;

        }


        .btn-primary:hover {

            background: #1d4ed8;

        }


        .btn-edit {

            background: #fef3c7;

            color: #92400e;

        }


        .btn-delete {

            background: #fee2e2;

            color: #991b1b;

        }


        .btn-back {

            background: #e5e7eb;

            color: #111827;

        }


        .card {

            background: white;

            border-radius: 14px;

            box-shadow: 0 5px 20px rgba(0,0,0,0.08);

            overflow: hidden;

        }


        table {

            width: 100%;

            border-collapse: collapse;

        }


        th {

            background: #f9fafb;

            text-align: left;

            padding: 15px;

            font-size: 13px;

            color: #6b7280;

            text-transform: uppercase;

        }


        td {

            padding: 15px;

            border-top: 1px solid #e5e7eb;

            vertical-align: middle;

        }


        .photo {

            width: 55px;

            height: 55px;

            border-radius: 50%;

            object-fit: cover;

            background: #e5e7eb;

        }


        .no-photo {

            width: 55px;

            height: 55px;

            border-radius: 50%;

            background: #dbeafe;

            display: flex;

            align-items: center;

            justify-content: center;

            font-weight: bold;

            color: #2563eb;

        }


        .badge {

            display: inline-block;

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        .founder {

            background: #fef3c7;

            color: #92400e;

        }


        .active {

            background: #dcfce7;

            color: #166534;

        }


        .inactive {

            background: #fee2e2;

            color: #991b1b;

        }


        .actions {

            display: flex;

            gap: 8px;

        }


        .empty {

            text-align: center;

            padding: 50px;

            color: #6b7280;

        }


        @media (max-width: 800px) {

            .header {

                flex-direction: column;

                align-items: flex-start;

            }

            .card {

                overflow-x: auto;

            }

            table {

                min-width: 850px;

            }

        }

    </style>

</head>


<body>


<div class="container">


    <div class="header">

        <div>

            <h1>Présidents de l'AERL</h1>

            <div class="subtitle">
                Gestion des anciens et actuels présidents de l'association
            </div>

        </div>


        <div>

            <a href="dashboard.php" class="btn btn-back">
                ← Dashboard
            </a>

            <a href="ajouter_president.php" class="btn btn-primary">
                + Ajouter un président
            </a>

        </div>

    </div>


    <div class="card">


        <?php if (count($presidents) > 0): ?>

            <table>

                <thead>

                    <tr>

                        <th>Ordre</th>

                        <th>Photo</th>

                        <th>Nom</th>

                        <th>Mandat</th>

                        <th>Fondateur</th>

                        <th>Statut</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>

                <?php foreach ($presidents as $president): ?>

                    <tr>


                        <td>

                            <?= htmlspecialchars($president["ordre"] ?? "") ?>

                        </td>


                        <td>

                            <?php if (!empty($president["photo"])): ?>

                                <img
                                    src="<?= htmlspecialchars($president["photo"]) ?>"
                                    class="photo"
                                    alt="Photo"
                                >

                            <?php else: ?>

                                <div class="no-photo">

                                    <?= strtoupper(
                                        substr(
                                            $president["nom"] ?? "P",
                                            0,
                                            1
                                        )
                                    ) ?>

                                </div>

                            <?php endif; ?>

                        </td>


                        <td>

                            <strong>

                                <?= htmlspecialchars(
                                    $president["nom"]
                                ) ?>

                            </strong>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $president["mandat_debut"] ?? ""
                            ) ?>

                            -

                            <?= htmlspecialchars(
                                $president["mandat_fin"] ?? "Présent"
                            ) ?>

                        </td>


                        <td>

                            <?php if (!empty($president["fondateur"])): ?>

                                <span class="badge founder">
                                    Fondateur
                                </span>

                            <?php else: ?>

                                Non

                            <?php endif; ?>

                        </td>


                        <td>

                            <?php if (!empty($president["actif"])): ?>

                                <span class="badge active">
                                    Actif
                                </span>

                            <?php else: ?>

                                <span class="badge inactive">
                                    Inactif
                                </span>

                            <?php endif; ?>

                        </td>


                        <td>

                            <div class="actions">

                                <a
                                    href="modifier_president.php?id=<?= $president["id"] ?>"
                                    class="btn btn-edit"
                                >
                                    Modifier
                                </a>

                                <a
                                    href="supprimer_president.php?id=<?= $president["id"] ?>"
                                    class="btn btn-delete"
                                    onclick="return confirm('Voulez-vous vraiment supprimer ce président ?');"
                                >
                                    Supprimer
                                </a>

                            </div>

                        </td>


                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>


        <?php else: ?>

            <div class="empty">

                <h3>Aucun président enregistré</h3>

                <p>
                    Commencez par ajouter le premier président.
                </p>

            </div>

        <?php endif; ?>


    </div>


</div>


</body>

</html>