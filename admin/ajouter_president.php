<?php

session_start();

require_once "../config/database.php";


if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


$erreur = "";
$succes = "";


$nom = "";
$photo = "";
$mandat_debut = "";
$mandat_fin = "";
$fondateur = 0;
$biographie = "";
$ordre = "";
$actif = 1;


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $mandat_debut = trim($_POST["mandat_debut"] ?? "");
    $mandat_fin = trim($_POST["mandat_fin"] ?? "");
    $fondateur = isset($_POST["fondateur"]) ? 1 : 0;
    $biographie = trim($_POST["biographie"] ?? "");
    $ordre = trim($_POST["ordre"] ?? "");
    $actif = isset($_POST["actif"]) ? 1 : 0;


    /*
    |--------------------------------------------------------------------------
    | GESTION DE LA PHOTO
    |--------------------------------------------------------------------------
    */

    $photo = "";


    if (
        isset($_FILES["photo"])
        && $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {

            $erreur = "Une erreur est survenue lors de l'envoi de la photo.";

        } elseif ($_FILES["photo"]["size"] > 5 * 1024 * 1024) {

            $erreur = "La photo ne doit pas dépasser 5 Mo.";

        } else {

            $fichierTmp = $_FILES["photo"]["tmp_name"];

            /*
            | Vérifier qu'il s'agit réellement d'une image
            */

            $imageInfo = @getimagesize($fichierTmp);


            if ($imageInfo === false) {

                $erreur = "Le fichier sélectionné n'est pas une image valide.";

            } else {

                $mime = $imageInfo["mime"] ?? "";


                $mimesAutorises = [
                    "image/jpeg" => "jpg",
                    "image/png"  => "png",
                    "image/webp" => "webp"
                ];


                if (!isset($mimesAutorises[$mime])) {

                    $erreur =
                        "Format non autorisé. Utilisez JPG, PNG ou WebP.";

                } else {

                    /*
                    | Dossier de destination
                    */

                    $dossierUpload = "../uploads/president/";


                    if (!is_dir($dossierUpload)) {

                        if (!mkdir($dossierUpload, 0755, true)) {

                            $erreur =
                                "Impossible de créer le dossier de stockage des photos.";

                        }

                    }


                    if ($erreur === "") {

                        /*
                        | Générer un nom de fichier unique
                        */

                        $extension = $mimesAutorises[$mime];

                        $nomFichier =
                            "president_"
                            . bin2hex(random_bytes(8))
                            . "."
                            . $extension;


                        $destination =
                            $dossierUpload . $nomFichier;


                        /*
                        | Déplacer le fichier
                        */

                        if (
                            move_uploaded_file(
                                $fichierTmp,
                                $destination
                            )
                        ) {

                            /*
                            | Chemin enregistré dans la base
                            */

                            $photo =
                                "uploads/president/"
                                . $nomFichier;

                        } else {

                            $erreur =
                                "Impossible d'enregistrer la photo.";

                        }

                    }

                }

            }

        }

    }


    /*
    |--------------------------------------------------------------------------
    | ENREGISTREMENT DU PRÉSIDENT
    |--------------------------------------------------------------------------
    */

    if ($erreur === "" && $nom === "") {

        $erreur = "Le nom du président est obligatoire.";

    }


    if ($erreur === "") {

        try {

            $sql = "INSERT INTO presidents
                    (
                        nom,
                        photo,
                        mandat_debut,
                        mandat_fin,
                        fondateur,
                        biographie,
                        ordre,
                        actif
                    )
                    VALUES
                    (
                        :nom,
                        :photo,
                        :mandat_debut,
                        :mandat_fin,
                        :fondateur,
                        :biographie,
                        :ordre,
                        :actif
                    )";


            $stmt = $pdo->prepare($sql);


            $stmt->execute([

                ":nom" => $nom,

                ":photo" => $photo ?: null,

                ":mandat_debut" => $mandat_debut ?: null,

                ":mandat_fin" => $mandat_fin ?: null,

                ":fondateur" => $fondateur,

                ":biographie" => $biographie ?: null,

                ":ordre" => $ordre ?: null,

                ":actif" => $actif

            ]);


            $succes =
                "Le président a été ajouté avec succès !";


            $nom = "";
            $photo = "";
            $mandat_debut = "";
            $mandat_fin = "";
            $fondateur = 0;
            $biographie = "";
            $ordre = "";
            $actif = 1;


        } catch (PDOException $e) {

            $erreur =
                "Erreur lors de l'ajout : "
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

    <title>Ajouter un président - AERL</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {

            margin: 0;

            font-family: Arial, sans-serif;

            background: #f4f7fb;

            color: #1f2937;

        }


        .container {

            max-width: 900px;

            margin: 40px auto;

            padding: 0 20px;

        }


        .top {

            display: flex;

            justify-content: space-between;

            align-items: center;

            margin-bottom: 25px;

        }


        h1 {

            margin: 0;

        }


        .back {

            text-decoration: none;

            background: #e5e7eb;

            color: #111827;

            padding: 10px 16px;

            border-radius: 8px;

        }


        .card {

            background: white;

            padding: 30px;

            border-radius: 14px;

            box-shadow: 0 5px 20px rgba(0,0,0,0.08);

        }


        .message {

            padding: 14px;

            border-radius: 8px;

            margin-bottom: 20px;

        }


        .success {

            background: #dcfce7;

            color: #166534;

        }


        .error {

            background: #fee2e2;

            color: #991b1b;

        }


        .grid {

            display: grid;

            grid-template-columns: repeat(2, 1fr);

            gap: 20px;

        }


        .field {

            display: flex;

            flex-direction: column;

        }


        .full {

            grid-column: 1 / -1;

        }


        label {

            font-weight: bold;

            margin-bottom: 7px;

        }


        input,
        textarea {

            padding: 12px;

            border: 1px solid #d1d5db;

            border-radius: 8px;

            font-size: 15px;

        }


        input:focus,
        textarea:focus {

            outline: none;

            border-color: #2563eb;

        }


        textarea {

            min-height: 130px;

            resize: vertical;

        }


        /*
        |--------------------------------------------------------------------------
        | CHAMP PHOTO
        |--------------------------------------------------------------------------
        */

        .photo-help {

            margin-top: 7px;

            font-size: 13px;

            color: #6b7280;

        }


        .photo-input {

            padding: 10px;

            background: #f9fafb;

            cursor: pointer;

        }


        .checkbox {

            display: flex;

            align-items: center;

            gap: 10px;

        }


        .checkbox input {

            width: 18px;

            height: 18px;

        }


        .actions {

            margin-top: 30px;

            display: flex;

            gap: 12px;

        }


        button {

            border: none;

            background: #2563eb;

            color: white;

            padding: 13px 25px;

            border-radius: 8px;

            cursor: pointer;

            font-size: 15px;

        }


        button:hover {

            background: #1d4ed8;

        }


        .cancel {

            text-decoration: none;

            background: #e5e7eb;

            color: #111827;

            padding: 13px 25px;

            border-radius: 8px;

        }


        @media (max-width: 700px) {

            .grid {

                grid-template-columns: 1fr;

            }


            .full {

                grid-column: auto;

            }


            .top {

                flex-direction: column;

                align-items: flex-start;

                gap: 15px;

            }

        }

    </style>

</head>


<body>


<div class="container">


    <div class="top">

        <h1>Ajouter un président</h1>

        <a
            href="presidents.php"
            class="back"
        >
            ← Retour aux présidents
        </a>

    </div>


    <div class="card">


        <?php if ($succes): ?>

            <div class="message success">

                <?= htmlspecialchars($succes) ?>

            </div>

        <?php endif; ?>


        <?php if ($erreur): ?>

            <div class="message error">

                <?= htmlspecialchars($erreur) ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
        >


            <div class="grid">


                <!-- NOM -->

                <div class="field full">

                    <label>
                        Nom complet *
                    </label>

                    <input
                        type="text"
                        name="nom"
                        value="<?= htmlspecialchars($nom) ?>"
                        placeholder="Ex : Dr Adama Ndiaye"
                        required
                    >

                </div>


                <!-- DEBUT DU MANDAT -->

                <div class="field">

                    <label>
                        Début du mandat
                    </label>

                    <input
                        type="number"
                        name="mandat_debut"
                        value="<?= htmlspecialchars($mandat_debut) ?>"
                        placeholder="Ex : 2015"
                        min="1900"
                        max="2100"
                    >

                </div>


                <!-- FIN DU MANDAT -->

                <div class="field">

                    <label>
                        Fin du mandat
                    </label>

                    <input
                        type="number"
                        name="mandat_fin"
                        value="<?= htmlspecialchars($mandat_fin) ?>"
                        placeholder="Ex : 2017"
                        min="1900"
                        max="2100"
                    >

                </div>


                <!-- ORDRE -->

                <div class="field">

                    <label>
                        Ordre d'affichage
                    </label>

                    <input
                        type="number"
                        name="ordre"
                        value="<?= htmlspecialchars($ordre) ?>"
                        placeholder="Ex : 1"
                        min="1"
                    >

                </div>


                <!-- PHOTO -->

                <div class="field">

                    <label for="photo">
                        Photo du président
                    </label>

                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        class="photo-input"
                        accept="image/jpeg,image/png,image/webp"
                    >

                    <div class="photo-help">
                        Formats acceptés : JPG, PNG, WebP — maximum 5 Mo.
                    </div>

                </div>


                <!-- BIOGRAPHIE -->

                <div class="field full">

                    <label>
                        Biographie
                    </label>

                    <textarea
                        name="biographie"
                        placeholder="Présentation ou biographie du président..."
                    ><?= htmlspecialchars($biographie) ?></textarea>

                </div>


                <!-- FONDATEUR -->

                <div class="field">

                    <label class="checkbox">

                        <input
                            type="checkbox"
                            name="fondateur"
                            <?= $fondateur ? "checked" : "" ?>
                        >

                        Membre fondateur

                    </label>

                </div>


                <!-- ACTIF -->

                <div class="field">

                    <label class="checkbox">

                        <input
                            type="checkbox"
                            name="actif"
                            <?= $actif ? "checked" : "" ?>
                        >

                        Président actif

                    </label>

                </div>


            </div>


            <div class="actions">

                <button type="submit">
                    Ajouter le président
                </button>

                <a
                    href="presidents.php"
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