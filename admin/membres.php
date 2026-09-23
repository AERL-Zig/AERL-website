<?php

session_start();

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| PROTECTION
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| RÉCUPÉRER LES MEMBRES
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT *
            FROM membres
            ORDER BY nom ASC, prenom ASC";

    $stmt = $pdo->query($sql);

    $membres = $stmt->fetchAll();

} catch (PDOException $e) {

    die(
        "Erreur lors de la récupération des membres : "
        . $e->getMessage()
    );

}

?>


<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Gestion des membres - AERL</title>


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            font-family: Arial, Helvetica, sans-serif;

            background: #f5f7fb;

            color: #333;

        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {

            position: fixed;

            left: 0;

            top: 0;

            width: 250px;

            height: 100vh;

            background: #0b5ed7;

            color: white;

            padding: 25px 15px;

        }


        .logo {

            text-align: center;

            margin-bottom: 35px;

        }


        .logo h1 {

            font-size: 30px;

            margin-bottom: 8px;

        }


        .logo p {

            font-size: 12px;

            opacity: 0.85;

        }


        .menu {

            list-style: none;

        }


        .menu li {

            margin-bottom: 8px;

        }


        .menu a {

            display: block;

            padding: 12px 15px;

            color: white;

            text-decoration: none;

            border-radius: 8px;

        }


        .menu a:hover {

            background: rgba(255,255,255,0.15);

        }


        .menu .active {

            background: rgba(255,255,255,0.20);

        }


        /* =====================================================
           CONTENU
        ===================================================== */

        .main {

            margin-left: 250px;

            min-height: 100vh;

        }


        .header {

            background: white;

            padding: 20px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow:
                0 2px 8px rgba(0,0,0,0.05);

        }


        .header h2 {

            color: #222;

        }


        .user {

            text-align: right;

        }


        .user strong {

            display: block;

        }


        .user span {

            font-size: 13px;

            color: #777;

        }


        .content {

            padding: 30px;

        }


        /* =====================================================
           TITRE + BOUTON
        ===================================================== */

        .top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 25px;

        }


        .top h1 {

            color: #222;

        }


        .btn {

            display: inline-block;

            padding: 12px 18px;

            border-radius: 8px;

            text-decoration: none;

            font-weight: bold;

        }


        .btn-primary {

            background: #0b5ed7;

            color: white;

        }


        .btn-primary:hover {

            background: #084298;

        }

        .btn-secondary {
    background: #6c757d;
    color: white;
}

.btn-secondary:hover {
    background: #5a6268;
}


        /* =====================================================
           TABLEAU
        ===================================================== */

        .table-container {

            background: white;

            border-radius: 12px;

            padding: 20px;

            box-shadow:
                0 3px 15px rgba(0,0,0,0.06);

            overflow-x: auto;

        }


        table {

            width: 100%;

            border-collapse: collapse;

        }


        th {

            background: #f1f4f8;

            padding: 14px;

            text-align: left;

            font-size: 14px;

        }


        td {

            padding: 14px;

            border-bottom: 1px solid #eee;

            font-size: 14px;

        }


        tr:hover {

            background: #fafafa;

        }


        .badge {

            padding: 5px 10px;

            border-radius: 20px;

            font-size: 12px;

            font-weight: bold;

        }


        .actif {

            background: #d1e7dd;

            color: #0f5132;

        }


        .inactif {

            background: #f8d7da;

            color: #842029;

        }


        .actions {

            display: flex;

            gap: 8px;

        }


        .btn-edit {

            background: #ffc107;

            color: #212529;

        }


        .btn-delete {

            background: #dc3545;

            color: white;

        }


        .empty {

            text-align: center;

            padding: 40px;

            color: #777;

        }


        @media (max-width: 700px) {

            .sidebar {

                position: relative;

                width: 100%;

                height: auto;

            }


            .main {

                margin-left: 0;

            }


            .top {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;

            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     MENU
========================================================= -->

<aside class="sidebar">

    <div class="logo">

        <h1>AERL</h1>

        <p>Administration</p>

    </div>


    <ul class="menu">

        <li>

            <a href="dashboard.php">

                🏠 Tableau de bord

            </a>

        </li>


        <li>

            <a href="membres.php"
               class="active">

                👥 Membres

            </a>

        </li>


        <li>

            <a href="#">

                📅 Événements

            </a>

        </li>


        <li>

            <a href="#">

                👤 Présidents

            </a>

        </li>


        <li>

            <a href="#">

                🏛️ Bureau exécutif

            </a>

        </li>


        <li>

            <a href="#">

                📋 Commissions

            </a>

        </li>


        <li>

            <a href="#">

                🖼️ Galerie

            </a>

        </li>


        <li>

            <a href="#">

                📄 Documents

            </a>

        </li>


        <li>

            <a href="#">

                ⚙️ Paramètres

            </a>

        </li>


        <li>

            <a href="logout.php">

                🚪 Déconnexion

            </a>

        </li>

    </ul>

</aside>



<!-- =========================================================
     CONTENU PRINCIPAL
========================================================= -->

<main class="main">


    <header class="header">

        <h2>
            Gestion des membres
        </h2>


        <div class="user">

            <strong>

                <?= htmlspecialchars(
                    $_SESSION["user_prenom"]
                    . " "
                    . $_SESSION["user_nom"]
                ) ?>

            </strong>


            <span>

                <?= htmlspecialchars(
                    $_SESSION["role_nom"]
                ) ?>

            </span>

        </div>

    </header>



    <div class="content">


        <div class="top">

    <h1>
        Membres de l'AERL
    </h1>

    <div style="display: flex; gap: 10px; align-items: center;">

        <a
            href="dashboard.php"
            class="btn btn-secondary"
        >
            ← Retour au dashboard
        </a>

        <a
            href="ajouter_membre.php"
            class="btn btn-primary"
        >
            + Ajouter un membre
        </a>

    </div>

</div>



        <div class="table-container">


            <?php if (count($membres) > 0) : ?>


                <table>

                    <thead>

                        <tr>

                            <th>
                                Matricule
                            </th>

                            <th>
                                Nom
                            </th>

                            <th>
                                Prénom
                            </th>

                            <th>
                                Sexe
                            </th>

                            <th>
                                Niveau
                            </th>

                            <th>
                                Département
                            </th>

                            <th>
                                Statut
                            </th>

                            <th>
                                Actions
                            </th>

                        </tr>

                    </thead>


                    <tbody>


                        <?php foreach ($membres as $membre) : ?>


                            <tr>

                                <td>

                                    <?= htmlspecialchars(
                                        $membre["matricule"]
                                        ?? ""
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $membre["nom"]
                                        ?? ""
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $membre["prenom"]
                                        ?? ""
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $membre["sexe"]
                                        ?? ""
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $membre["niveau"]
                                        ?? ""
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $membre["departement"]
                                        ?? ""
                                    ) ?>

                                </td>


                                <td>

                                    <?php

                                    $statut =
                                        $membre["statut"]
                                        ?? "actif";

                                    ?>


                                    <span
                                        class="badge
                                        <?= $statut === "actif"
                                            ? "actif"
                                            : "inactif" ?>"
                                    >

                                        <?= htmlspecialchars(
                                            $statut
                                        ) ?>

                                    </span>

                                </td>


                                <td>

                                    <div class="actions">


                                        <a
                                            href="modifier_membre.php?id=<?= $membre["id"] ?>"
                                            class="btn btn-edit"
                                        >

                                            Modifier

                                        </a>


                                        <a
                                            href="supprimer_membre.php?id=<?= $membre["id"] ?>"
                                            class="btn btn-delete"
                                            onclick="return confirm(
                                                'Voulez-vous vraiment supprimer ce membre ?'
                                            );"
                                        >

                                            Supprimer

                                        </a>


                                    </div>

                                </td>

                            </tr>


                        <?php endforeach; ?>


                    </tbody>

                </table>


            <?php else : ?>


                <div class="empty">

                    <h3>
                        Aucun membre enregistré
                    </h3>

                    <p>
                        Commencez par ajouter le premier membre
                        de l'amicale.
                    </p>

                </div>


            <?php endif; ?>


        </div>


    </div>


</main>


</body>

</html>