<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: albums.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| CHARGER L'ALBUM
|--------------------------------------------------------------------------
*/

try {

    $sql = "
        SELECT *
        FROM albums
        WHERE id = :id
    ";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $album = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$album) {
        header("Location: albums.php");
        exit;
    }

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement de l'album : "
        . $e->getMessage()
    );
}


$erreur = "";


/*
|--------------------------------------------------------------------------
| RÉCUPÉRER LES ÉVÉNEMENTS
|--------------------------------------------------------------------------
*/

try {

    $stmtEvents = $pdo->query("
        SELECT
            id,
            titre,
            date_evenement
        FROM evenements
        ORDER BY date_evenement ASC, id ASC
    ");

    $evenements = $stmtEvents->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $evenements = [];

    $erreur =
        "Impossible de récupérer les événements : "
        . $e->getMessage();
}


/*
|--------------------------------------------------------------------------
| MODIFIER L'ALBUM
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");

    $description = trim(
        $_POST["description"] ?? ""
    );

    $evenement_id = !empty($_POST["evenement_id"])
        ? (int) $_POST["evenement_id"]
        : null;


    if ($titre === "") {

        $erreur = "Le titre de l'album est obligatoire.";

    } else {

        try {

            /*
            |--------------------------------------------------------------------------
            | VÉRIFIER L'ÉVÉNEMENT
            |--------------------------------------------------------------------------
            */

            if ($evenement_id !== null) {

                $stmtVerification = $pdo->prepare("
                    SELECT id
                    FROM evenements
                    WHERE id = ?
                ");

                $stmtVerification->execute([
                    $evenement_id
                ]);

                if (!$stmtVerification->fetch()) {

                    $erreur =
                        "L'événement sélectionné n'existe pas.";
                }
            }


            /*
            |--------------------------------------------------------------------------
            | MODIFICATION
            |--------------------------------------------------------------------------
            */

            if ($erreur === "") {

                $sql = "
                    UPDATE albums
                    SET
                        titre = :titre,
                        description = :description,
                        evenement_id = :evenement_id
                    WHERE id = :id
                ";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":titre" => $titre,
                    ":description" => $description,
                    ":evenement_id" => $evenement_id,
                    ":id" => $id
                ]);

                header("Location: albums.php");
                exit;
            }

        } catch (PDOException $e) {

            $erreur =
                "Impossible de modifier l'album : "
                . $e->getMessage();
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

    <title>Modifier un album - AERL</title>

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
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            background: white;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        select:focus,
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        .aide {
            margin-top: 7px;
            color: #6b7280;
            font-size: 13px;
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

        .cancel:hover {
            background: #d1d5db;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="box">

        <h1>
            Modifier l'album
        </h1>


        <?php if ($erreur): ?>

            <div class="error">
                <?= htmlspecialchars($erreur) ?>
            </div>

        <?php endif; ?>


        <form method="POST">


            <!-- TITRE -->

            <label for="titre">
                Titre de l'album *
            </label>

            <input
                type="text"
                id="titre"
                name="titre"
                value="<?= htmlspecialchars(
                    $_POST["titre"]
                    ?? $album["titre"]
                    ?? ""
                ) ?>"
                required
            >


            <!-- DESCRIPTION -->

            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars(
                $_POST["description"]
                ?? $album["description"]
                ?? ""
            ) ?></textarea>


            <!-- ÉVÉNEMENT ASSOCIÉ -->

            <label for="evenement_id">
                Événement associé
            </label>

            <select
                id="evenement_id"
                name="evenement_id"
            >

                <option value="">
                    -- Aucun événement --
                </option>

                <?php foreach ($evenements as $evenement): ?>

                    <?php

                    $evenementSelectionne =
                        isset($_POST["evenement_id"])
                            ? (int) $_POST["evenement_id"]
                            : (int) (
                                $album["evenement_id"] ?? 0
                            );

                    ?>

                    <option
                        value="<?= (int) $evenement["id"] ?>"
                        <?= $evenementSelectionne
                            === (int) $evenement["id"]
                            ? "selected"
                            : ""
                        ?>
                    >

                        <?= htmlspecialchars(
                            $evenement["titre"]
                        ) ?>

                    </option>

                <?php endforeach; ?>

            </select>

            <div class="aide">
                Sélectionnez l'événement auquel cet album est associé.
            </div>


            <!-- BOUTONS -->

            <div class="buttons">

                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a
                    href="albums.php"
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