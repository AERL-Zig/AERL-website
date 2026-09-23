<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";


/* =========================================================
   RÉCUPÉRATION DES INFORMATIONS
   ========================================================= */

$stmt = $pdo->query("
    SELECT
        id,
        section,
        contenu,
        created_at,
        updated_at
    FROM informations
    ORDER BY id ASC
");

$informations = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Gestion des informations - AERL</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }


        .container {
            width: 92%;
            max-width: 1200px;
            margin: 40px auto;
        }


        /* =====================================================
           EN-TÊTE
           ===================================================== */

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 25px;
        }


        .top h1 {
            margin: 0;
            color: #1e3a8a;
            font-size: 28px;
        }


        .top p {
            margin: 7px 0 0;
            color: #64748b;
        }


        .actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }


        /* =====================================================
           BOUTONS
           ===================================================== */

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            cursor: pointer;

            padding: 10px 15px;

            border-radius: 7px;

            font-size: 13px;
            font-weight: bold;
        }


        .btn-ajouter {
            background: #1e3a8a;
            color: white;
        }


        .btn-ajouter:hover {
            background: #2563eb;
        }


        .btn-retour {
            background: #e5e7eb;
            color: #1f2937;
        }


        .btn-retour:hover {
            background: #d1d5db;
        }


        .btn-modifier {
            background: #fef3c7;
            color: #92400e;
        }


        .btn-modifier:hover {
            background: #fde68a;
        }


        .btn-supprimer {
            background: #fee2e2;
            color: #991b1b;
        }


        .btn-supprimer:hover {
            background: #fecaca;
        }


        /* =====================================================
           TABLEAU
           ===================================================== */

        .table-card {
            background: white;

            border-radius: 14px;

            box-shadow:
                0 8px 25px rgba(15, 23, 42, 0.08);

            overflow-x: auto;

            border: 1px solid #e5e7eb;
        }


        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }


        th {
            background: #1e3a8a;
            color: white;

            padding: 14px;

            text-align: left;

            font-size: 13px;
        }


        td {
            padding: 14px;

            border-bottom: 1px solid #e5e7eb;

            vertical-align: top;

            font-size: 14px;
        }


        tr:last-child td {
            border-bottom: none;
        }


        tr:hover td {
            background: #f8fafc;
        }


        /* =====================================================
           SECTION
           ===================================================== */

        .section-badge {
            display: inline-block;

            background: #dbeafe;
            color: #1e3a8a;

            padding: 6px 10px;

            border-radius: 15px;

            font-size: 12px;

            font-weight: bold;
        }


        /* =====================================================
           CONTENU
           ===================================================== */

        .contenu {
            max-width: 600px;

            color: #475569;

            line-height: 1.5;

            white-space: normal;
        }


        /* =====================================================
           ACTIONS
           ===================================================== */

        .actions-cell {
            white-space: nowrap;
        }


        /* =====================================================
           ÉTAT VIDE
           ===================================================== */

        .empty {
            text-align: center;

            padding: 45px 20px;

            color: #64748b;
        }


        /* =====================================================
           RESPONSIVE
           ===================================================== */

        @media (max-width: 700px) {

            .top {
                flex-direction: column;
                align-items: flex-start;
            }


            .top h1 {
                font-size: 23px;
            }

        }

    </style>

</head>


<body>


<div class="container">


    <!-- =====================================================
         EN-TÊTE
         ===================================================== -->

    <div class="top">

        <div>

            <h1>
                Gestion des informations
            </h1>

            <p>
                Gérez les contenus affichés sur le site public de l'AERL.
            </p>

        </div>


        <div class="actions">

            <a
                href="dashboard.php"
                class="btn btn-retour"
            >
                ← Retour
            </a>


            <a
                href="ajouter_information.php"
                class="btn btn-ajouter"
            >
                + Ajouter une information
            </a>

        </div>

    </div>


    <!-- =====================================================
         TABLEAU
         ===================================================== -->

    <div class="table-card">


        <?php if (!empty($informations)): ?>


            <table>

                <thead>

                    <tr>

                        <th>
                            ID
                        </th>

                        <th>
                            Section
                        </th>

                        <th>
                            Contenu
                        </th>

                        <th>
                            Dernière modification
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>


                <tbody>


                <?php foreach ($informations as $information): ?>


                    <tr>


                        <td>
                            <?= (int) $information["id"] ?>
                        </td>


                        <td>

                            <span class="section-badge">

                                <?= htmlspecialchars(
                                    $information["section"]
                                ) ?>

                            </span>

                        </td>


                        <td>

                            <div class="contenu">

                                <?= nl2br(
                                    htmlspecialchars(
                                        $information["contenu"]
                                    )
                                ) ?>

                            </div>

                        </td>


                        <td>

                            <?= htmlspecialchars(
                                $information["updated_at"]
                            ) ?>

                        </td>


                        <td class="actions-cell">


                            <a
                                href="modifier_information.php?id=<?= (int) $information["id"] ?>"
                                class="btn btn-modifier"
                            >
                                Modifier
                            </a>


                            <a
                                href="supprimer_information.php?id=<?= (int) $information["id"] ?>"
                                class="btn btn-supprimer"
                                onclick="return confirm('Voulez-vous vraiment supprimer cette information ?');"
                            >
                                Supprimer
                            </a>


                        </td>


                    </tr>


                <?php endforeach; ?>


                </tbody>

            </table>


        <?php else: ?>


            <div class="empty">

                <h3>
                    Aucune information
                </h3>

                <p>
                    Aucune information n'est actuellement enregistrée.
                </p>

            </div>


        <?php endif; ?>


    </div>


</div>


</body>

</html>