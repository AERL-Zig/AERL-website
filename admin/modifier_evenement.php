<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: evenements.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| CHARGER L'ÉVÉNEMENT
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT *
            FROM evenements
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $evenement = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$evenement) {
        header("Location: evenements.php");
        exit;
    }

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement de l'événement : "
        . $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| CHARGER LES CATÉGORIES
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT id, nom
            FROM categories_evenements
            ORDER BY id ASC";

    $stmt = $pdo->query($sql);

    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement des catégories : "
        . $e->getMessage()
    );
}


$erreur = "";


/*
|--------------------------------------------------------------------------
| MODIFIER L'ÉVÉNEMENT
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $categorie_id = $_POST["categorie_id"] ?? "";
    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $date_evenement = $_POST["date_evenement"] ?? "";
    $heure = $_POST["heure"] ?? "";
    $lieu = trim($_POST["lieu"] ?? "");
    $publie = isset($_POST["publie"]) ? 1 : 0;


    if (
        $categorie_id === "" ||
        $titre === "" ||
        $description === "" ||
        $date_evenement === ""
    ) {

        $erreur = "Veuillez remplir tous les champs obligatoires.";

    } else {

        /*
        |--------------------------------------------------------------------------
        | CONSERVER L'IMAGE ACTUELLE
        |--------------------------------------------------------------------------
        */

        $image_couverture =
            $evenement["image_couverture"] ?? null;


        /*
        |--------------------------------------------------------------------------
        | NOUVELLE IMAGE
        |--------------------------------------------------------------------------
        */

        if (
            isset($_FILES["image_couverture"]) &&
            $_FILES["image_couverture"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["image_couverture"]["error"] !== UPLOAD_ERR_OK) {

                $erreur = "Erreur lors de l'envoi de la nouvelle image.";

            } else {

                $fichier = $_FILES["image_couverture"];

                /*
                |--------------------------------------------------------------------------
                | LIMITE 5 MO
                |--------------------------------------------------------------------------
                */

                if ($fichier["size"] > 5 * 1024 * 1024) {

                    $erreur = "L'image ne doit pas dépasser 5 Mo.";

                } else {

                    /*
                    |--------------------------------------------------------------------------
                    | TYPES AUTORISÉS
                    |--------------------------------------------------------------------------
                    */

                    $typesAutorises = [
                        "image/jpeg" => "jpg",
                        "image/png"  => "png",
                        "image/webp" => "webp"
                    ];

                    $finfo = finfo_open(FILEINFO_MIME_TYPE);
                    $mime = finfo_file(
                        $finfo,
                        $fichier["tmp_name"]
                    );
                    finfo_close($finfo);

                    if (!isset($typesAutorises[$mime])) {

                        $erreur =
                            "Format d'image non autorisé. Utilisez JPG, PNG ou WEBP.";

                    } elseif (
                        @getimagesize($fichier["tmp_name"]) === false
                    ) {

                        $erreur =
                            "Le fichier envoyé n'est pas une image valide.";

                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | DOSSIER
                        |--------------------------------------------------------------------------
                        */

                        $dossier = "../uploads/evenements/";

                        if (!is_dir($dossier)) {
                            mkdir($dossier, 0755, true);
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | NOM UNIQUE
                        |--------------------------------------------------------------------------
                        */

                        $extension = $typesAutorises[$mime];

                        $nomFichier =
                            "event_" .
                            date("Ymd_His") .
                            "_" .
                            bin2hex(random_bytes(5)) .
                            "." .
                            $extension;

                        $cheminFichier =
                            $dossier . $nomFichier;


                        if (!move_uploaded_file(
                            $fichier["tmp_name"],
                            $cheminFichier
                        )) {

                            $erreur =
                                "Impossible d'enregistrer la nouvelle image.";

                        } else {

                            /*
                            | Nouveau chemin
                            */
                            $image_couverture =
                                "uploads/evenements/" . $nomFichier;


                            /*
                            |--------------------------------------------------------------------------
                            | SUPPRIMER L'ANCIENNE IMAGE
                            |--------------------------------------------------------------------------
                            */

                            if (
                                !empty($evenement["image_couverture"]) &&
                                strpos(
                                    $evenement["image_couverture"],
                                    "uploads/evenements/"
                                ) === 0
                            ) {

                                $ancienneImage =
                                    "../" .
                                    $evenement["image_couverture"];

                                if (
                                    is_file($ancienneImage) &&
                                    $ancienneImage !== $cheminFichier
                                ) {
                                    @unlink($ancienneImage);
                                }
                            }
                        }
                    }
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | ENREGISTREMENT
        |--------------------------------------------------------------------------
        */

        if ($erreur === "") {

            try {

                $sql = "UPDATE evenements
                        SET
                            categorie_id = :categorie_id,
                            titre = :titre,
                            description = :description,
                            date_evenement = :date_evenement,
                            heure = :heure,
                            lieu = :lieu,
                            image_couverture = :image_couverture,
                            publie = :publie
                        WHERE id = :id";

                $stmt = $pdo->prepare($sql);

                $stmt->execute([
                    ":categorie_id" => $categorie_id,
                    ":titre" => $titre,
                    ":description" => $description,
                    ":date_evenement" => $date_evenement,
                    ":heure" => $heure !== "" ? $heure : null,
                    ":lieu" => $lieu !== "" ? $lieu : null,
                    ":image_couverture" => $image_couverture,
                    ":publie" => $publie,
                    ":id" => $id
                ]);

                header("Location: evenements.php");
                exit;

            } catch (PDOException $e) {

                $erreur =
                    "Impossible de modifier l'événement : "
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

    <title>Modifier un événement - AERL</title>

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
            max-width: 800px;
            margin: 40px auto;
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

        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 7px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
        }

        textarea {
            min-height: 150px;
            resize: vertical;
        }

        .current-image {
            margin-top: 8px;
            color: #6b7280;
            font-size: 13px;
        }

        .current-image img {
            display: block;
            max-width: 220px;
            max-height: 140px;
            margin-top: 8px;
            border-radius: 8px;
            object-fit: cover;
        }

        .file-info {
            margin-top: 7px;
            font-size: 13px;
            color: #6b7280;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox input {
            width: auto;
        }

        .buttons {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        button,
        .cancel {
            border: none;
            padding: 11px 17px;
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

        @media (max-width: 700px) {

            .grid {
                grid-template-columns: 1fr;
            }

            .full {
                grid-column: auto;
            }

        }

    </style>

</head>

<body>

<div class="container">

    <div class="box">

        <h1>
            Modifier l'événement
        </h1>


        <?php if ($erreur): ?>

            <div class="error">
                <?= htmlspecialchars($erreur) ?>
            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
        >

            <div class="grid">


                <!-- CATÉGORIE -->

                <div>

                    <label for="categorie_id">
                        Catégorie *
                    </label>

                    <select
                        id="categorie_id"
                        name="categorie_id"
                        required
                    >

                        <option value="">
                            -- Choisir une catégorie --
                        </option>

                        <?php foreach ($categories as $categorie): ?>

                            <option
                                value="<?= (int) $categorie["id"] ?>"
                                <?= (
                                    $categorie["id"]
                                    == $evenement["categorie_id"]
                                )
                                    ? "selected"
                                    : ""
                                ?>
                            >

                                <?= htmlspecialchars(
                                    $categorie["nom"]
                                ) ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <!-- TITRE -->

                <div>

                    <label for="titre">
                        Titre *
                    </label>

                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        value="<?= htmlspecialchars(
                            $_POST["titre"]
                            ?? $evenement["titre"]
                            ?? ""
                        ) ?>"
                        required
                    >

                </div>


                <!-- DESCRIPTION -->

                <div class="full">

                    <label for="description">
                        Description *
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        required
                    ><?= htmlspecialchars(
                        $_POST["description"]
                        ?? $evenement["description"]
                        ?? ""
                    ) ?></textarea>

                </div>


                <!-- DATE -->

                <div>

                    <label for="date_evenement">
                        Date *
                    </label>

                    <input
                        type="date"
                        id="date_evenement"
                        name="date_evenement"
                        value="<?= htmlspecialchars(
                            $_POST["date_evenement"]
                            ?? $evenement["date_evenement"]
                            ?? ""
                        ) ?>"
                        required
                    >

                </div>


                <!-- HEURE -->

                <div>

                    <label for="heure">
                        Heure
                    </label>

                    <input
                        type="time"
                        id="heure"
                        name="heure"
                        value="<?= htmlspecialchars(
                            $_POST["heure"]
                            ?? $evenement["heure"]
                            ?? ""
                        ) ?>"
                    >

                </div>


                <!-- LIEU -->

                <div>

                    <label for="lieu">
                        Lieu
                    </label>

                    <input
                        type="text"
                        id="lieu"
                        name="lieu"
                        value="<?= htmlspecialchars(
                            $_POST["lieu"]
                            ?? $evenement["lieu"]
                            ?? ""
                        ) ?>"
                    >

                </div>


                <!-- IMAGE -->

                <div>

                    <label for="image_couverture">
                        Image de couverture
                    </label>

                    <input
                        type="file"
                        id="image_couverture"
                        name="image_couverture"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    >

                    <div class="file-info">
                        Formats acceptés : JPG, PNG, WEBP — maximum 5 Mo.
                    </div>


                    <?php if (!empty($evenement["image_couverture"])): ?>

                        <div class="current-image">

                            Image actuelle :

                            <img
                                src="../<?= htmlspecialchars(
                                    $evenement["image_couverture"]
                                ) ?>"
                                alt="Image actuelle"
                            >

                        </div>

                    <?php endif; ?>

                </div>


                <!-- PUBLICATION -->

                <div class="full">

                    <div class="checkbox">

                        <input
                            type="checkbox"
                            id="publie"
                            name="publie"
                            <?= !empty($evenement["publie"])
                                ? "checked"
                                : ""
                            ?>
                        >

                        <label for="publie">
                            Événement publié
                        </label>

                    </div>

                </div>

            </div>


            <div class="buttons">

                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a
                    href="evenements.php"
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