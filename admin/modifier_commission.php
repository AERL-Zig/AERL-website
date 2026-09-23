<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}


$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {

    header("Location: commissions.php");
    exit;

}


try {

    $sql = "SELECT *
            FROM commissions
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $commission = $stmt->fetch();


    if (!$commission) {

        header("Location: commissions.php");
        exit;

    }

} catch (PDOException $e) {

    die("Erreur : " . $e->getMessage());

}


$erreur = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $ordre = 0;


    if ($nom === "") {

        $erreur = "Le nom de la commission est obligatoire.";

    } else {

        try {

            $sql = "UPDATE commissions
                    SET
                        nom = :nom,
                        description = :description,
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nom" => $nom,
                ":description" => $description,
                ":id" => $id
            ]);


            header("Location: commissions.php");
            exit;

        } catch (PDOException $e) {

            $erreur = "Impossible de modifier la commission : "
                    . $e->getMessage();

        }

    }

}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Modifier une commission - AERL</title>

    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7f6;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 50px auto;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            margin-bottom: 25px;
            color: #0f766e;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .checkbox {
            margin-top: 18px;
        }

        .checkbox label {
            display: inline;
            margin-left: 8px;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .cancel {
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
        }

        button {
            background: #2563eb;
            color: white;
        }

        .cancel {
            background: #e5e7eb;
            color: #111827;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="box">

        <h1>Modifier la commission</h1>


        <?php if ($erreur): ?>

            <div class="error">
                <?= htmlspecialchars($erreur) ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <label for="nom">
                Nom de la commission
            </label>

            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= htmlspecialchars($commission["nom"]) ?>"
                required
            >


            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars($commission["description"] ?? "") ?></textarea>


            <div class="buttons">

                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a
                    href="commissions.php"
                    class="cancel"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</div>

</body>

</html>