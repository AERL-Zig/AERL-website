<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$album_id = $_GET["album_id"] ?? null;

if (!$album_id || !is_numeric($album_id)) {
    header("Location: albums.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| RÉCUPÉRER L'ALBUM
|--------------------------------------------------------------------------
*/

try {

    $sql = "SELECT
                id,
                titre,
                description
            FROM albums
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $album_id
    ]);

    $album = $stmt->fetch();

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
| TRAITEMENT DE L'UPLOAD
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $description = trim(
        $_POST["description"] ?? ""
    );

    $ordre = intval(
        $_POST["ordre"] ?? 1
    );


    if (
        !isset($_FILES["photo"]) ||
        $_FILES["photo"]["error"] !== UPLOAD_ERR_OK
    ) {

        $erreur = "Veuillez sélectionner une image.";

    } else {

        $fichier = $_FILES["photo"];


        /*
        |--------------------------------------------------------------------------
        | VÉRIFIER LA TAILLE
        |--------------------------------------------------------------------------
        */

        $taille_max = 5 * 1024 * 1024;

        if ($fichier["size"] > $taille_max) {

            $erreur =
                "L'image est trop volumineuse. "
                . "La taille maximale est de 5 Mo.";

        } else {


            /*
            |--------------------------------------------------------------------------
            | VÉRIFIER LE TYPE RÉEL DU FICHIER
            |--------------------------------------------------------------------------
            */

            $types_autorises = [
                "image/jpeg",
                "image/png",
                "image/webp",
                "image/gif"
            ];


            $finfo = finfo_open(
                FILEINFO_MIME_TYPE
            );

            $type_reel = finfo_file(
                $finfo,
                $fichier["tmp_name"]
            );

            finfo_close($finfo);


            if (
                !in_array(
                    $type_reel,
                    $types_autorises,
                    true
                )
            ) {

                $erreur =
                    "Format d'image non autorisé.";

            } else {


                /*
                |--------------------------------------------------------------------------
                | VÉRIFIER RÉELLEMENT L'IMAGE
                |--------------------------------------------------------------------------
                */

                if (
                    @getimagesize(
                        $fichier["tmp_name"]
                    ) === false
                ) {

                    $erreur =
                        "Le fichier sélectionné "
                        . "n'est pas une image valide.";

                } else {


                    /*
                    |--------------------------------------------------------------------------
                    | CRÉER LE DOSSIER D'UPLOAD
                    |--------------------------------------------------------------------------
                    */

                    $dossier = "../uploads/galerie/";


                    if (!is_dir($dossier)) {

                        if (
                            !mkdir(
                                $dossier,
                                0755,
                                true
                            )
                        ) {

                            $erreur =
                                "Impossible de créer "
                                . "le dossier d'upload.";

                        }

                    }


                    if ($erreur === "") {


                        /*
                        |--------------------------------------------------------------------------
                        | EXTENSION SELON LE TYPE RÉEL
                        |--------------------------------------------------------------------------
                        */

                        $extensions = [
                            "image/jpeg" => "jpg",
                            "image/png" => "png",
                            "image/webp" => "webp",
                            "image/gif" => "gif"
                        ];

                        $extension =
                            $extensions[$type_reel];


                        /*
                        |--------------------------------------------------------------------------
                        | GÉNÉRER UN NOM UNIQUE
                        |--------------------------------------------------------------------------
                        */

                        $nom_fichier =
                            "album_"
                            . $album_id
                            . "_"
                            . bin2hex(
                                random_bytes(8)
                            )
                            . "."
                            . $extension;


                        $chemin_complet =
                            $dossier . $nom_fichier;


                        $chemin_base =
                            "uploads/galerie/"
                            . $nom_fichier;


                        /*
                        |--------------------------------------------------------------------------
                        | DÉPLACER LE FICHIER
                        |--------------------------------------------------------------------------
                        */

                        if (
                            move_uploaded_file(
                                $fichier["tmp_name"],
                                $chemin_complet
                            )
                        ) {

                            try {

                                $sql = "INSERT INTO galerie
                                        (
                                            album_id,
                                            photo,
                                            description,
                                            ordre
                                        )
                                        VALUES
                                        (
                                            :album_id,
                                            :photo,
                                            :description,
                                            :ordre
                                        )";

                                $stmt =
                                    $pdo->prepare($sql);

                                $stmt->execute([
                                    ":album_id" => $album_id,
                                    ":photo" => $chemin_base,
                                    ":description" => $description,
                                    ":ordre" => $ordre
                                ]);


                                header(
                                    "Location: photos_album.php?id="
                                    . $album_id
                                );

                                exit;


                            } catch (PDOException $e) {

                                /*
                                |--------------------------------------------------------------------------
                                | SUPPRIMER LE FICHIER SI
                                | L'INSERTION SQL ÉCHOUE
                                |--------------------------------------------------------------------------
                                */

                                if (
                                    file_exists(
                                        $chemin_complet
                                    )
                                ) {

                                    unlink(
                                        $chemin_complet
                                    );

                                }


                                $erreur =
                                    "Impossible d'enregistrer "
                                    . "la photo : "
                                    . $e->getMessage();

                            }

                        } else {

                            $erreur =
                                "Impossible de transférer "
                                . "l'image.";

                        }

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
        Ajouter une photo - AERL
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
            margin-bottom: 10px;
        }

        .subtitle {
            color: #6b7280;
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

        input:focus,
        textarea:focus {
            outline: none;
            border-color: #2563eb;
        }

        textarea {
            min-height: 120px;
            resize: vertical;
        }

        .file-help {
            margin-top: 7px;
            color: #6b7280;
            font-size: 12px;
        }

        .preview {
            margin-top: 15px;
            display: none;
            width: 100%;
            max-height: 280px;
            object-fit: cover;
            border-radius: 10px;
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

        .cancel:hover {
            background: #d1d5db;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="box">

        <h1>
            Ajouter une photo
        </h1>

        <p class="subtitle">

            Album :

            <strong>
                <?= htmlspecialchars(
                    $album["titre"]
                ) ?>
            </strong>

        </p>


        <?php if ($erreur): ?>

            <div class="error">

                <?= htmlspecialchars($erreur) ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
        >


            <label for="photo">
                Choisir une image *
            </label>

            <input
                type="file"
                id="photo"
                name="photo"
                accept="image/jpeg,image/png,image/webp,image/gif"
                required
            >

            <div class="file-help">

                Formats acceptés :
                JPG, PNG, WEBP et GIF.

                Taille maximale :
                5 Mo.

            </div>


            <img
                id="preview"
                class="preview"
                alt="Aperçu de l'image"
            >


            <label for="description">
                Description
            </label>

            <textarea
                id="description"
                name="description"
                placeholder="Décrivez cette photo..."
            ></textarea>


            <label for="ordre">
                Ordre d'affichage
            </label>

            <input
                type="number"
                id="ordre"
                name="ordre"
                value="1"
                min="1"
            >


            <div class="buttons">

                <button type="submit">
                    Ajouter la photo
                </button>

                <a
                    href="photos_album.php?id=<?= $album_id ?>"
                    class="cancel"
                >
                    Annuler
                </a>

            </div>

        </form>

    </div>

</div>


<script>

const photoInput =
    document.getElementById("photo");

const preview =
    document.getElementById("preview");


photoInput.addEventListener(
    "change",
    function () {

        const fichier =
            this.files[0];

        if (!fichier) {

            preview.style.display =
                "none";

            preview.src = "";

            return;
        }

        const url =
            URL.createObjectURL(fichier);

        preview.src = url;

        preview.style.display =
            "block";

    }
);

</script>

</body>

</html>