<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: categories_evenements.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Récupérer la catégorie
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT *
            FROM categories_evenements
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $categorie = $stmt->fetch();

    if (!$categorie) {
        header("Location: categories_evenements.php");
        exit;
    }

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement de la catégorie : "
        . $e->getMessage()
    );
}


$erreur = "";


/*
|--------------------------------------------------------------------------
| Modifier la catégorie
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $description = trim($_POST["description"] ?? "");

    if ($nom === "") {

        $erreur = "Le nom de la catégorie est obligatoire.";

    } else {

        try {

            $sql = "UPDATE categories_evenements
                    SET
                        nom = :nom,
                        description = :description
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nom" => $nom,
                ":description" => $description,
                ":id" => $id
            ]);

            header("Location: categories_evenements.php");
            exit;

        } catch (PDOException $e) {

            if ($e->getCode() == 23000) {

                $erreur = "Cette catégorie existe déjà.";

            } else {

                $erreur = "Impossible de modifier la catégorie : "
                        . $e->getMessage();
            }
        }
    }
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

    <title>Modifier une catégorie - AERL</title>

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
            color: #0f766e;
            margin-bottom: 25px;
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
            margin-bottom: 7px;
            margin-top: 18px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .cancel {
            padding: 11px 17px;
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

        button:hover {
            background: #1d4ed8;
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

        <h1>
            Modifier la catégorie
        </h1>


        <?php if ($erreur): ?>

            <div class="error">
                <?= htmlspecialchars($erreur) ?>
            </div>

        <?php endif; ?>


        <form method="POST">


            <label for="nom">
                Nom de la catégorie
            </label>

            <input
                type="text"
                id="nom"
                name="nom"
                value="<?= htmlspecialchars(
                    $categorie["nom"]
                ) ?>"
                required
            >


            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars(
                $categorie["description"] ?? ""
            ) ?></textarea>


            <div class="buttons">

                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a
                    href="categories_evenements.php"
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