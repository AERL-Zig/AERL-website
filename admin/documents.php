<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$stmt = $pdo->query("
    SELECT 
        id,
        titre,
        fichier,
        description,
        telechargements,
        publie,
        created_at
    FROM documents
    ORDER BY id DESC
");

$documents = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion des documents - AERL</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .btn-retour {
           display: inline-block;
           text-decoration: none;
           background: #e5e7eb;
           color: #1f2937;
           padding: 9px 14px;
           border-radius: 7px;
           font-size: 13px;
           font-weight: bold;
        }

.btn-retour:hover {
    background: #d1d5db;
}

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        .header h1 {
            font-size: 28px;
            color: #1e3a8a;
        }

        .btn-ajouter {
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: bold;
        }

        .btn-ajouter:hover {
            background: #162d6b;
        }

        .card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        thead {
            background: #1e3a8a;
            color: white;
        }

        th,
        td {
            padding: 13px 12px;
            border-bottom: 1px solid #e5e7eb;
            text-align: left;
            font-size: 14px;
        }

        tbody tr:hover {
            background: #f8fafc;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .publie {
            background: #dcfce7;
            color: #166534;
        }

        .non-publie {
            background: #fee2e2;
            color: #991b1b;
        }

        .actions {
            display: flex;
            gap: 7px;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            border: none;
            padding: 7px 11px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-telecharger {
            background: #2563eb;
            color: white;
        }

        .btn-telecharger:hover {
            background: #1d4ed8;
        }

        .btn-modifier {
            background: #f59e0b;
            color: white;
        }

        .btn-modifier:hover {
            background: #d97706;
        }

        .btn-supprimer {
            background: #dc2626;
            color: white;
        }

        .btn-supprimer:hover {
            background: #b91c1c;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #6b7280;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="header">

    <a href="dashboard.php" class="btn-retour">
    ← Retour
    </a>

        <h1>📄 Gestion des documents</h1>

        <a href="ajouter_document.php" class="btn-ajouter">
            + Ajouter un document
        </a>

    </div>

    <div class="card">

        <?php if (count($documents) > 0): ?>

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Titre</th>
                        <th>Description</th>
                        <th>Téléchargements</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($documents as $document): ?>

                    <tr>

                        <td>
                            <?= (int) $document["id"] ?>
                        </td>

                        <td>
                            <strong>
                                <?= htmlspecialchars($document["titre"]) ?>
                            </strong>
                        </td>

                        <td>
                            <?php if (!empty($document["description"])): ?>

                                <?= htmlspecialchars($document["description"]) ?>

                            <?php else: ?>

                                <span style="color:#9ca3af;">
                                    Aucune description
                                </span>

                            <?php endif; ?>
                        </td>

                        <td>
                            <?= (int) $document["telechargements"] ?>
                        </td>

                        <td>

                            <?php if ($document["publie"]): ?>

                                <span class="badge publie">
                                    Publié
                                </span>

                            <?php else: ?>

                                <span class="badge non-publie">
                                    Non publié
                                </span>

                            <?php endif; ?>

                        </td>

                        <td>
                            <?= htmlspecialchars($document["created_at"]) ?>
                        </td>

                        <td>

                            <div class="actions">

                                <!-- BOUTON TÉLÉCHARGER -->
                                <a
                                    href="telecharger_document.php?id=<?= (int) $document["id"] ?>"
                                    class="btn btn-telecharger"
                                >
                                    ⬇ Télécharger
                                </a>

                                <!-- BOUTON MODIFIER -->
                                <a
                                    href="modifier_document.php?id=<?= (int) $document["id"] ?>"
                                    class="btn btn-modifier"
                                >
                                    Modifier
                                </a>

                                <!-- BOUTON SUPPRIMER -->
                                <a
                                    href="supprimer_document.php?id=<?= (int) $document["id"] ?>"
                                    class="btn btn-supprimer"
                                    onclick="return confirm('Voulez-vous vraiment supprimer ce document ?');"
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

                <p>Aucun document enregistré pour le moment.</p>

                <br>

                <a href="ajouter_document.php" class="btn-ajouter">
                    + Ajouter le premier document
                </a>

            </div>

        <?php endif; ?>

    </div>

</div>

</body>

</html>