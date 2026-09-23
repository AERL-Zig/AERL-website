<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| RÉCUPÉRATION DES UTILISATEURS
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT
        u.id,
        u.nom,
        u.prenom,
        u.email,
        u.telephone,
        u.actif,
        u.dernier_login,
        u.created_at,
        r.nom AS role_nom
    FROM utilisateurs u
    INNER JOIN roles r
        ON u.role_id = r.id
    ORDER BY u.created_at DESC
");

$utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| MESSAGE
|--------------------------------------------------------------------------
*/

$message = $_GET["message"] ?? "";
$typeMessage = $_GET["type"] ?? "success";

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Gestion des administrateurs - AERL</title>

    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        .admin-page {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .admin-header h2 {
            margin: 0;
        }

        .btn-admin {
            display: inline-block;
            padding: 12px 18px;
            background: #1e3a8a;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn-admin:hover {
            opacity: 0.9;
        }

        .table-container {
            overflow-x: auto;
            background: #ffffff;
            border-radius: 8px;
            padding: 15px;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
        }

        .admin-table th,
        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
            vertical-align: middle;
        }

        .admin-table th {
            background: #f5f5f5;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
        }

        .badge-actif {
            background: #dcfce7;
            color: #166534;
        }

        .badge-inactif {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-role {
            background: #e0e7ff;
            color: #3730a3;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .btn-small {
            display: inline-block;
            padding: 7px 11px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-edit {
            background: #2563eb;
            color: #ffffff;
        }

        .btn-delete {
            background: #dc2626;
            color: #ffffff;
        }

        .alert {
            padding: 14px 18px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
        }

        .empty {
            text-align: center;
            padding: 30px;
        }

    </style>

</head>

<body>


<div class="admin-page">

    <div class="admin-header">

        <div>

            <h2>
                👤 Gestion des administrateurs
            </h2>

            <p>
                Gérer les comptes utilisateurs et leurs rôles.
            </p>

        </div>

        <div>

            <a
                href="dashboard.php"
                class="btn-admin"
            >
                ← Dashboard
            </a>

            <a
                href="ajouter_utilisateur.php"
                class="btn-admin"
            >
                + Ajouter un administrateur
            </a>

        </div>

    </div>


    <?php if ($message !== ""): ?>

        <div
            class="alert <?= $typeMessage === "error" ? "alert-error" : "alert-success" ?>"
        >
            <?= htmlspecialchars($message, ENT_QUOTES, "UTF-8") ?>
        </div>

    <?php endif; ?>


    <div class="table-container">

        <?php if (!empty($utilisateurs)): ?>

            <table class="admin-table">

                <thead>

                    <tr>

                        <th>
                            Nom
                        </th>

                        <th>
                            Email
                        </th>

                        <th>
                            Téléphone
                        </th>

                        <th>
                            Rôle
                        </th>

                        <th>
                            Statut
                        </th>

                        <th>
                            Dernière connexion
                        </th>

                        <th>
                            Actions
                        </th>

                    </tr>

                </thead>

                <tbody>

                    <?php foreach ($utilisateurs as $utilisateur): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= htmlspecialchars(
                                        $utilisateur["prenom"] . " " . $utilisateur["nom"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>
                                </strong>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $utilisateur["email"],
                                    ENT_QUOTES,
                                    "UTF-8"
                                ) ?>

                            </td>


                            <td>

                                <?= !empty($utilisateur["telephone"])
                                    ? htmlspecialchars(
                                        $utilisateur["telephone"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    )
                                    : "—"
                                ?>

                            </td>


                            <td>

                                <span class="badge badge-role">

                                    <?= htmlspecialchars(
                                        $utilisateur["role_nom"],
                                        ENT_QUOTES,
                                        "UTF-8"
                                    ) ?>

                                </span>

                            </td>


                            <td>

                                <?php if ($utilisateur["actif"]): ?>

                                    <span class="badge badge-actif">
                                        Actif
                                    </span>

                                <?php else: ?>

                                    <span class="badge badge-inactif">
                                        Inactif
                                    </span>

                                <?php endif; ?>

                            </td>


                            <td>

                                <?php if (!empty($utilisateur["dernier_login"])): ?>

                                    <?= date(
                                        "d/m/Y H:i",
                                        strtotime($utilisateur["dernier_login"])
                                    ) ?>

                                <?php else: ?>

                                    Jamais

                                <?php endif; ?>

                            </td>


                            <td>

                                <div class="actions">

                                    <a
                                        href="modifier_utilisateur.php?id=<?= (int) $utilisateur["id"] ?>"
                                        class="btn-small btn-edit"
                                    >
                                        Modifier
                                    </a>


                                    <?php if ((int) $utilisateur["id"] !== (int) $_SESSION["user_id"]): ?>

                                        <a
                                            href="supprimer_utilisateur.php?id=<?= (int) $utilisateur["id"] ?>"
                                            class="btn-small btn-delete"
                                            onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');"
                                        >
                                            Supprimer
                                        </a>

                                    <?php endif; ?>

                                </div>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        <?php else: ?>

            <div class="empty">

                <p>
                    Aucun utilisateur enregistré.
                </p>

            </div>

        <?php endif; ?>

    </div>

</div>


</body>

</html>