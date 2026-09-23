<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

try {

    $sql = "SELECT *
            FROM commissions
            ORDER BY nom ASC";

    $stmt = $pdo->query($sql);

    $commissions = $stmt->fetchAll();

} catch (PDOException $e) {

    die("Erreur lors du chargement des commissions : " . $e->getMessage());

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Gestion des commissions - AERL</title>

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
            background: #1b3bee;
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
            max-width: 1200px;
            margin: 30px auto;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .top h2 {
            font-size: 24px;
        }

        .btn {
            display: inline-block;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 8px;
            color: white;
            background: #255dec;
            font-weight: bold;
        }

        .btn:hover {
            background: #115e59;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .card {
            background: white;
            border-radius: 14px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        .card h3 {
            color: #0f766e;
            margin-bottom: 12px;
            font-size: 21px;
        }

        .description {
            color: #6b7280;
            min-height: 50px;
            margin-bottom: 15px;
        }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
            margin-bottom: 18px;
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
            flex-wrap: wrap;
        }
        
        .edit {
            background: #2563eb;
        }

        .delete {
            background: #dc2626;
        }

        .members {
            background: #7c3aed;
        }

        .empty {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 12px;
            color: #6b7280;
        }

    </style>

</head>

<body>

<div class="header">

    <h1>Gestion des commissions</h1>

    <a href="dashboard.php" class="back">
        ← Retour au tableau de bord
    </a>

</div>


<div class="container">

    <div class="top">

        <h2>Les commissions de l'AERL</h2>

        <a href="ajouter_commission.php" class="btn">
            + Ajouter une commission
        </a>

    </div>


    <?php if (count($commissions) > 0): ?>

        <div class="grid">

            <?php foreach ($commissions as $commission): ?>

                <div class="card">

                    <h3>
                        <?= htmlspecialchars($commission["nom"]) ?>
                    </h3>

                    <p class="description">

                        <?php

                        if (!empty($commission["description"])) {

                            echo htmlspecialchars($commission["description"]);

                        } else {

                            echo "Aucune description renseignée.";

                        }

                        ?>

                    </p>


                    <span class="status active">
                     Commission active
                    </span>
                    <div class="actions">

                        <a
                            href="modifier_commission.php?id=<?= $commission["id"] ?>"
                            class="btn edit"
                        >
                            Modifier
                        </a>


                        <a
                            href="gerer_membres_commission.php?id=<?= $commission["id"] ?>"
                            class="btn members"
                        >
                            Membres
                        </a>


                        <a
                            href="supprimer_commission.php?id=<?= $commission["id"] ?>"
                            class="btn delete"
                            onclick="return confirm('Voulez-vous vraiment supprimer cette commission ?');"
                        >
                            Supprimer
                        </a>

                    </div>

                </div>

            <?php endforeach; ?>

        </div>

    <?php else: ?>

        <div class="empty">

            <h3>Aucune commission</h3>

            <p>
                Aucune commission n'est actuellement enregistrée.
            </p>

        </div>

    <?php endif; ?>

</div>

</body>

</html>