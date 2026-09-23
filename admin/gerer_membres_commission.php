<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$commission_id = $_GET["id"] ?? null;

if (!$commission_id || !is_numeric($commission_id)) {
    header("Location: commissions.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Récupérer la commission
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT *
            FROM commissions
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $commission_id
    ]);

    $commission = $stmt->fetch();

    if (!$commission) {
        header("Location: commissions.php");
        exit;
    }

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement de la commission : "
        . $e->getMessage()
    );

}


/*
|--------------------------------------------------------------------------
| Ajouter un membre à la commission
|--------------------------------------------------------------------------
*/

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $fonction = trim($_POST["fonction"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $photo = trim($_POST["photo"] ?? "");


    if ($nom === "") {

        $erreur = "Le nom du membre est obligatoire.";

    } else {

        try {

            $sql = "INSERT INTO membres_commission
                    (
                        commission_id,
                        nom,
                        fonction,
                        photo,
                        telephone,
                        email
                    )
                    VALUES
                    (
                        :commission_id,
                        :nom,
                        :fonction,
                        :photo,
                        :telephone,
                        :email
                    )";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":commission_id" => $commission_id,
                ":nom" => $nom,
                ":fonction" => $fonction,
                ":photo" => $photo,
                ":telephone" => $telephone,
                ":email" => $email
            ]);

            header(
                "Location: gerer_membres_commission.php?id="
                . $commission_id
            );

            exit;

        } catch (PDOException $e) {

            $erreur = "Impossible d'ajouter le membre : "
                    . $e->getMessage();

        }

    }

}


/*
|--------------------------------------------------------------------------
| Récupérer les membres de la commission
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT *
            FROM membres_commission
            WHERE commission_id = :commission_id
            ORDER BY nom ASC";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":commission_id" => $commission_id
    ]);

    $membresCommission = $stmt->fetchAll();

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement des membres : "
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

    <title>
        Membres - <?= htmlspecialchars($commission["nom"]) ?> - AERL
    </title>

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
            max-width: 1200px;
            margin: 30px auto;
        }

        .title {
            margin-bottom: 25px;
        }

        .title h2 {
            color: #0f766e;
            margin-bottom: 8px;
        }

        .title p {
            color: #6b7280;
        }

        .box {
            background: white;
            padding: 25px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            margin-bottom: 25px;
        }

        .box h3 {
            margin-bottom: 18px;
            color: #111827;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        .field {
            margin-bottom: 5px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            border: none;
            text-decoration: none;
            padding: 10px 15px;
            border-radius: 7px;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .add {
            background: #0f766e;
            margin-top: 10px;
        }

        .add:hover {
            background: #115e59;
        }

        .delete {
            background: #dc2626;
        }

        .delete:hover {
            background: #b91c1c;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px;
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

        .empty {
            padding: 25px;
            text-align: center;
            color: #6b7280;
        }

        .count {
            display: inline-block;
            background: #ede9fe;
            color: #6d28d9;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
            margin-left: 8px;
        }

        .member-photo {
            width: 45px;
            height: 45px;
            object-fit: cover;
            border-radius: 50%;
        }

        .no-photo {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #e5e7eb;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #6b7280;
            font-size: 12px;
        }

        .mobile-table {
            overflow-x: auto;
        }

        @media (max-width: 700px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

        }

    </style>

</head>

<body>


<div class="header">

    <h1>
        Membres de la commission
    </h1>

    <a
        href="commissions.php"
        class="back"
    >
        ← Retour aux commissions
    </a>

</div>


<div class="container">


    <div class="title">

        <h2>
            <?= htmlspecialchars($commission["nom"]) ?>
        </h2>

        <p>
            <?= htmlspecialchars($commission["description"] ?? "") ?>
        </p>

    </div>


    <!-- Ajouter un membre -->

    <div class="box">

        <h3>
            Ajouter un membre à cette commission
        </h3>


        <?php if ($erreur): ?>

            <div class="error">
                <?= htmlspecialchars($erreur) ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <div class="form-grid">


                <div class="field full">

                    <label for="nom">
                        Nom et prénom
                    </label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        placeholder="Exemple : Fatou Ndiaye"
                        required
                    >

                </div>


                <div class="field">

                    <label for="fonction">
                        Fonction
                    </label>

                    <input
                        type="text"
                        id="fonction"
                        name="fonction"
                        placeholder="Exemple : Responsable"
                    >

                </div>


                <div class="field">

                    <label for="telephone">
                        Téléphone
                    </label>

                    <input
                        type="text"
                        id="telephone"
                        name="telephone"
                        placeholder="Exemple : 77 000 00 00"
                    >

                </div>


                <div class="field">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Exemple : membre@email.com"
                    >

                </div>


                <div class="field">

                    <label for="photo">
                        Photo
                    </label>

                    <input
                        type="text"
                        id="photo"
                        name="photo"
                        placeholder="Exemple : images/membres/photo.jpg"
                    >

                </div>


            </div>


            <button
                type="submit"
                class="btn add"
            >
                + Ajouter le membre
            </button>

        </form>

    </div>


    <!-- Liste des membres -->

    <div class="box">

        <h3>

            Membres de cette commission

            <span class="count">
                <?= count($membresCommission) ?>
            </span>

        </h3>


        <?php if (count($membresCommission) > 0): ?>

            <div class="mobile-table">

                <table>

                    <thead>

                        <tr>

                            <th>
                                Photo
                            </th>

                            <th>
                                Nom
                            </th>

                            <th>
                                Fonction
                            </th>

                            <th>
                                Téléphone
                            </th>

                            <th>
                                Email
                            </th>

                            <th>
                                Action
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        <?php foreach ($membresCommission as $membre): ?>

                            <tr>

                                <td>

                                    <?php if (!empty($membre["photo"])): ?>

                                        <img
                                            src="<?= htmlspecialchars($membre["photo"]) ?>"
                                            alt="Photo"
                                            class="member-photo"
                                        >

                                    <?php else: ?>

                                        <div class="no-photo">
                                            N/A
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <strong>
                                        <?= htmlspecialchars(
                                            $membre["nom"]
                                        ) ?>
                                    </strong>

                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        $membre["fonction"] ?? "-"
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        $membre["telephone"] ?? "-"
                                    ) ?>
                                </td>


                                <td>
                                    <?= htmlspecialchars(
                                        $membre["email"] ?? "-"
                                    ) ?>
                                </td>


                                <td>

                                    <a
                                        href="supprimer_membre_commission.php?id=<?= $membre["id"] ?>&commission_id=<?= $commission_id ?>"
                                        class="btn delete"
                                        onclick="return confirm('Voulez-vous vraiment retirer ce membre de la commission ?');"
                                    >
                                        Retirer
                                    </a>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        <?php else: ?>

            <div class="empty">

                Aucun membre n'est encore enregistré
                dans cette commission.

            </div>

        <?php endif; ?>

    </div>


</div>

</body>

</html>