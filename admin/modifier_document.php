<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: documents.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Charger le document
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT *
            FROM documents
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $document = $stmt->fetch();

    if (!$document) {

        header("Location: documents.php");
        exit;

    }

} catch (PDOException $e) {

    die(
        "Erreur lors du chargement du document : "
        . $e->getMessage()
    );
}


$erreur = "";


/*
|--------------------------------------------------------------------------
| Modifier le document
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $publie = isset($_POST["publie"]) ? 1 : 0;


    if ($titre === "") {

        $erreur =
            "Le titre du document est obligatoire.";

    } else {

        try {


            /*
            Vérifier si un nouveau fichier est fourni
            */

            $nouveau_fichier_fourni =
                isset($_FILES["fichier"]) &&
                $_FILES["fichier"]["error"] === UPLOAD_ERR_OK;


            if ($nouveau_fichier_fourni) {

                $fichier = $_FILES["fichier"];

                $taille_max =
                    10 * 1024 * 1024;


                if (
                    $fichier["size"]
                    > $taille_max
                ) {

                    $erreur =
                        "Le fichier est trop volumineux. "
                        . "La taille maximale est de 10 Mo.";

                } else {


                    $types_autorises = [

                        "application/pdf" => "pdf",

                        "application/msword" => "doc",

                        "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                            => "docx",

                        "application/vnd.ms-excel" => "xls",

                        "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                            => "xlsx"

                    ];


                    $finfo =
                        finfo_open(
                            FILEINFO_MIME_TYPE
                        );


                    $type_reel =
                        finfo_file(
                            $finfo,
                            $fichier["tmp_name"]
                        );


                    finfo_close($finfo);


                    if (
                        !isset(
                            $types_autorises[
                                $type_reel
                            ]
                        )
                    ) {

                        $erreur =
                            "Type de fichier non autorisé.";

                    } else {


                        $dossier =
                            "../uploads/documents/";


                        if (!is_dir($dossier)) {

                            mkdir(
                                $dossier,
                                0755,
                                true
                            );

                        }


                        $extension =
                            $types_autorises[
                                $type_reel
                            ];


                        $nom_fichier =
                            "document_"
                            . bin2hex(
                                random_bytes(10)
                            )
                            . "."
                            . $extension;


                        $nouveau_chemin_complet =
                            $dossier
                            . $nom_fichier;


                        $nouveau_chemin_base =
                            "uploads/documents/"
                            . $nom_fichier;


                        if (
                            move_uploaded_file(
                                $fichier["tmp_name"],
                                $nouveau_chemin_complet
                            )
                        ) {


                            /*
                            Mettre à jour avec le nouveau fichier
                            */

                            $sql =
                                "UPDATE documents
                                 SET
                                    titre = :titre,
                                    fichier = :fichier,
                                    description = :description,
                                    publie = :publie
                                 WHERE id = :id";


                            $stmt =
                                $pdo->prepare($sql);


                            $stmt->execute([
                                ":titre" => $titre,
                                ":fichier" =>
                                    $nouveau_chemin_base,
                                ":description" =>
                                    $description,
                                ":publie" =>
                                    $publie,
                                ":id" => $id
                            ]);


                            /*
                            Supprimer l'ancien fichier
                            */

                            $ancien_fichier =
                                "../"
                                . $document["fichier"];


                            if (
                                file_exists(
                                    $ancien_fichier
                                )
                            ) {

                                unlink(
                                    $ancien_fichier
                                );
                            }


                            header(
                                "Location: documents.php"
                            );

                            exit;

                        } else {

                            $erreur =
                                "Impossible de transférer "
                                . "le nouveau fichier.";
                        }
                    }
                }

            } else {


                /*
                Aucun nouveau fichier :
                conserver l'ancien
                */

                $sql =
                    "UPDATE documents
                     SET
                        titre = :titre,
                        description = :description,
                        publie = :publie
                     WHERE id = :id";


                $stmt =
                    $pdo->prepare($sql);


                $stmt->execute([
                    ":titre" => $titre,
                    ":description" => $description,
                    ":publie" => $publie,
                    ":id" => $id
                ]);


                header(
                    "Location: documents.php"
                );

                exit;
            }

        } catch (PDOException $e) {

            $erreur =
                "Impossible de modifier le document : "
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

    <title>
        Modifier un document - AERL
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
        }

        .container {
            width: 90%;
            max-width: 750px;
            margin: 45px auto;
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

        .help {
            margin-top: 7px;
            color: #6b7280;
            font-size: 12px;
        }

        .current-file {
            background: #f3f4f6;
            padding: 10px;
            border-radius: 8px;
            margin-top: 8px;
            font-size: 13px;
            color: #4b5563;
            word-break: break-all;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-top: 18px;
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
            Modifier le document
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


            <label for="titre">
                Titre du document *
            </label>

            <input
                type="text"
                id="titre"
                name="titre"
                value="<?= htmlspecialchars(
                    $document["titre"]
                ) ?>"
                required
            >


            <label for="fichier">
                Remplacer le fichier
            </label>

            <input
                type="file"
                id="fichier"
                name="fichier"
                accept=".pdf,.doc,.docx,.xls,.xlsx"
            >

            <div class="help">
                Laissez vide pour conserver le fichier actuel.
                Taille maximale : 10 Mo.
            </div>


            <div class="current-file">

                Fichier actuel :
                <?= htmlspecialchars(
                    $document["fichier"]
                ) ?>

            </div>


            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
            ><?= htmlspecialchars(
                $document["description"] ?? ""
            ) ?></textarea>


            <div class="checkbox">

                <input
                    type="checkbox"
                    id="publie"
                    name="publie"
                    <?= !empty($document["publie"])
                        ? "checked"
                        : ""
                    ?>
                >

                <label for="publie">
                    Document publié
                </label>

            </div>


            <div class="buttons">

                <button type="submit">
                    Enregistrer les modifications
                </button>

                <a
                    href="documents.php"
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