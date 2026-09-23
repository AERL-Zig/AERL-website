<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$erreur = "";


/*
|--------------------------------------------------------------------------
| Ajouter le document
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $titre = trim($_POST["titre"] ?? "");
    $description = trim($_POST["description"] ?? "");

    $publie = isset($_POST["publie"]) ? 1 : 0;


    if ($titre === "") {

        $erreur = "Le titre du document est obligatoire.";

    } elseif (
        !isset($_FILES["fichier"]) ||
        $_FILES["fichier"]["error"] !== UPLOAD_ERR_OK
    ) {

        $erreur = "Veuillez sélectionner un fichier.";

    } else {

        $fichier = $_FILES["fichier"];


        /*
        Taille maximale : 10 Mo
        */

        $taille_max = 10 * 1024 * 1024;


        if ($fichier["size"] > $taille_max) {

            $erreur =
                "Le fichier est trop volumineux. "
                . "La taille maximale est de 10 Mo.";

        } else {


            /*
            Vérifier le type réel
            */

            $types_autorises = [

                "application/pdf" => "pdf",

                "application/msword" => "doc",

                "application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                    => "docx",

                "application/vnd.ms-excel" => "xls",

                "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
                    => "xlsx"

            ];


            $finfo = finfo_open(FILEINFO_MIME_TYPE);

            $type_reel = finfo_file(
                $finfo,
                $fichier["tmp_name"]
            );

            finfo_close($finfo);


            if (!isset($types_autorises[$type_reel])) {

                $erreur =
                    "Type de fichier non autorisé. "
                    . "Formats acceptés : PDF, DOC, DOCX, XLS et XLSX.";

            } else {


                /*
                Créer le dossier
                */

                $dossier = "../uploads/documents/";


                if (!is_dir($dossier)) {

                    if (!mkdir(
                        $dossier,
                        0755,
                        true
                    )) {

                        $erreur =
                            "Impossible de créer le dossier d'upload.";
                    }
                }


                if ($erreur === "") {

                    $extension =
                        $types_autorises[$type_reel];


                    $nom_fichier =
                        "document_"
                        . bin2hex(random_bytes(10))
                        . "."
                        . $extension;


                    $chemin_complet =
                        $dossier . $nom_fichier;


                    $chemin_base =
                        "uploads/documents/"
                        . $nom_fichier;


                    if (
                        move_uploaded_file(
                            $fichier["tmp_name"],
                            $chemin_complet
                        )
                    ) {

                        try {

                            $sql = "INSERT INTO documents
                                    (
                                        titre,
                                        fichier,
                                        description,
                                        publie,
                                        created_by
                                    )
                                    VALUES
                                    (
                                        :titre,
                                        :fichier,
                                        :description,
                                        :publie,
                                        :created_by
                                    )";

                            $stmt = $pdo->prepare($sql);

                            $stmt->execute([
                                ":titre" => $titre,
                                ":fichier" => $chemin_base,
                                ":description" => $description,
                                ":publie" => $publie,
                                ":created_by" => $_SESSION["user_id"]
                            ]);


                            header("Location: documents.php");
                            exit;

                        } catch (PDOException $e) {

                            if (
                                file_exists(
                                    $chemin_complet
                                )
                            ) {

                                unlink($chemin_complet);

                            }

                            $erreur =
                                "Impossible d'enregistrer le document : "
                                . $e->getMessage();
                        }

                    } else {

                        $erreur =
                            "Impossible de transférer le fichier.";
                    }
                }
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

    <title>
        Ajouter un document - AERL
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
            background: #0f766e;
            color: white;
        }

        button:hover {
            background: #115e59;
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
            Ajouter un document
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
                placeholder="Exemple : Règlement intérieur de l'AERL"
                required
            >


            <label for="fichier">
                Fichier *
            </label>

            <input
                type="file"
                id="fichier"
                name="fichier"
                accept=".pdf,.doc,.docx,.xls,.xlsx"
                required
            >

            <div class="help">
                Formats acceptés : PDF, DOC, DOCX, XLS et XLSX.
                Taille maximale : 10 Mo.
            </div>


            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                placeholder="Décrivez le document..."
            ></textarea>


            <div class="checkbox">

                <input
                    type="checkbox"
                    id="publie"
                    name="publie"
                    checked
                >

                <label for="publie">
                    Publier immédiatement
                </label>

            </div>


            <div class="buttons">

                <button type="submit">
                    Enregistrer le document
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

</html>s