<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$erreur = "";


/*
|--------------------------------------------------------------------------
| TRAITEMENT DU FORMULAIRE
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $evenement_id = !empty($_POST["evenement_id"])
        ? (int) $_POST["evenement_id"]
        : null;


    if ($titre === "") {

        $erreur = "Le titre de l'album est obligatoire.";

    } else {

        try {

            /*
            |--------------------------------------------------------------------------
            | VÉRIFIER L'ÉVÉNEMENT ASSOCIÉ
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
                    $erreur = "L'événement sélectionné n'existe pas.";
                }
            }


            /*
            |--------------------------------------------------------------------------
            | CRÉATION DE L'ALBUM
            |--------------------------------------------------------------------------
            */

            if ($erreur === "") {

                $stmt = $pdo->prepare("
                    INSERT INTO albums
                    (
                        evenement_id,
                        titre,
                        description
                    )
                    VALUES
                    (
                        ?,
                        ?,
                        ?
                    )
                ");

                $stmt->execute([
                    $evenement_id,
                    $titre,
                    $description
                ]);

                header("Location: albums.php");
                exit;
            }

        } catch (PDOException $e) {

            $erreur =
                "Erreur lors de la création de l'album : "
                . $e->getMessage();
        }
    }
}


/*
|--------------------------------------------------------------------------
| RÉCUPÉRATION DES ÉVÉNEMENTS
|--------------------------------------------------------------------------
|
| Cette liste correspond directement aux événements
| enregistrés dans la table evenements.
|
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

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Ajouter un album - AERL</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #1f2937;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 50px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            margin-top: 0;
            color: #1e3a8a;
        }

        .description {
            color: #6b7280;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        textarea,
        select {
            width: 100%;
            padding: 11px 12px;
            border: 1px solid #d1d5db;
            border-radius: 7px;
            font-size: 14px;
            background: white;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
        }

        .erreur {
            background: #fee2e2;
            color: #991b1b;
            padding: 12px 15px;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .aide {
            font-size: 13px;
            color: #6b7280;
            margin-top: 6px;
        }

        .actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn {
            display: inline-block;
            border: none;
            padding: 10px 16px;
            border-radius: 7px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-primary {
            background: #1e3a8a;
            color: white;
        }

        .btn-primary:hover {
            background: #2563eb;
        }

        .btn-retour {
            background: #e5e7eb;
            color: #1f2937;
        }

        .btn-retour:hover {
            background: #d1d5db;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="card">

        <h1>
            Créer un album
        </h1>

        <p class="description">
            Créez un album et, si nécessaire, associez-le à un événement.
        </p>


        <?php if ($erreur): ?>

            <div class="erreur">
                <?= htmlspecialchars($erreur) ?>
            </div>

        <?php endif; ?>


        <form method="POST">


            <!-- TITRE -->

            <div class="form-group">

                <label for="titre">
                    Titre de l'album *
                </label>

                <input
                    type="text"
                    id="titre"
                    name="titre"
                    placeholder="Exemple : Journée d'intégration 2026"
                    value="<?= htmlspecialchars(
                        $_POST["titre"] ?? ""
                    ) ?>"
                    required
                >

            </div>


            <!-- DESCRIPTION -->

            <div class="form-group">

                <label for="description">
                    Description
                </label>

                <textarea
                    id="description"
                    name="description"
                    placeholder="Décrivez brièvement cet album..."
                ><?= htmlspecialchars(
                    $_POST["description"] ?? ""
                ) ?></textarea>

            </div>


            <!-- ÉVÉNEMENT ASSOCIÉ -->

            <div class="form-group">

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

                        <option
                            value="<?= (int) $evenement["id"] ?>"
                            <?= (
                                isset($_POST["evenement_id"]) &&
                                $_POST["evenement_id"]
                                == $evenement["id"]
                            )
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
                    Les événements affichés ici sont ceux enregistrés
                    dans la liste des événements AERL.
                </div>

            </div>


            <!-- BOUTONS -->

            <div class="actions">

                <a
                    href="albums.php"
                    class="btn btn-retour"
                >
                    ← Retour
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                >
                    + Créer l'album
                </button>

            </div>

        </form>

    </div>

</div>

</body>

</html>