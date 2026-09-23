<?php

session_start();

require_once "../config/database.php";


// Vérifier la connexion
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


// Récupérer les membres du bureau
try {

    $sql = "SELECT *
            FROM bureau_executif
            ORDER BY ordre ASC, nom ASC";

    $stmt = $pdo->query($sql);

    $bureau = $stmt->fetchAll();


} catch (PDOException $e) {

    die(
        "Erreur lors de la récupération du bureau : "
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

    <title>Bureau exécutif - AERL</title>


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

            margin-top: 7px;

            color: #6b7280;

        }


        .buttons {

            display: flex;

            gap: 10px;

        }


        .btn {

            display: inline-block;

            padding: 11px 18px;

            border-radius: 8px;

            text-decoration: none;

            font-size: 14px;

        }


        .btn-primary {

            background: #2563eb;

            color: white;

        }


        .btn-primary:hover {

            background: #1d4ed8;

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


        .poste {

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


        .edit {

            background: #fef3c7;

            color: #92400e;

            padding: 8px 12px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 13px;

        }


        .delete {

            background: #fee2e2;

            color: #991b1b;

            padding: 8px 12px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 13px;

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

                min-width: 900px;

            }

        }

    </style>

</head>


<body>


<div class="container">


    <div class="header">


        <div>

            <h1>Bureau exécutif</h1>

            <div class="subtitle">

                Gestion des membres du bureau exécutif de l'AERL

            </div>

        </div>


        <div class="buttons">

            <a
                href="dashboard.php"
                class="btn btn-back"
            >
                ← Dashboard
            </a>


            <a
                href="ajouter_bureau.php"
                class="btn btn-primary"
            >
                + Ajouter un membre
            </a>

        </div>


    </div>


    <div class="card">


        <?php if (count($bureau) > 0): ?>


            <table>


                <thead>

                    <tr>

                        <th>Ordre</th>

                        <th>Photo</th>

                        <th>Nom</th>

                        <th>Poste</th>

                        <th>Téléphone</th>

                        <th>Email</th>

                        <th>Statut</th>

                        <th>Actions</th>

                    </tr>

                </thead>


                <tbody>


                <?php foreach ($bureau as $membre): ?>


                    <tr>


                        <td>

                            <?= htmlspecialchars(
                                $membre["ordre"] ?? ""
                            ) ?>

                        </td>


                        <td>

                            <?php if (!empty($membre["photo"])): ?>

                                <img
                                    src="<?= htmlspecialchars(
                                        $membre["photo"]
                                    ) ?>"
                                    class="photo"
                                    alt="Photo"
                                >

                            <?php else: ?>

                                <div class="no-photo">

                                    <?= strtoupper(
                                        substr(
                                            $membre["nom"] ?? "A",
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
                                    $membre["nom"] ?? ""
                                ) ?>

                            </strong>

                        </td>


                        <td>

                            <span class="poste">

                                <?= htmlspecialchars(
                                    $membre["poste"] ?? ""
                                ) ?>

                            </span>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $membre["telephone"] ?? ""
                            ) ?>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $membre["email"] ?? ""
                            ) ?>

                        </td>


                        <td>

                            <?php if (!empty($membre["actif"])): ?>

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
                                    href="modifier_bureau.php?id=<?= $membre["id"] ?>"
                                    class="edit"
                                >
                                    Modifier
                                </a>


                                <a
                                    href="supprimer_bureau.php?id=<?= $membre["id"] ?>"
                                    class="delete"
                                    onclick="return confirm('Voulez-vous vraiment supprimer ce membre du bureau ?');"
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

                <h3>Aucun membre du bureau</h3>

                <p>
                    Commencez par ajouter les membres du bureau exécutif.
                </p>

            </div>


        <?php endif; ?>


    </div>


</div>


</body>

</html>