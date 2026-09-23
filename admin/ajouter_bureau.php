<?php

session_start();

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| Vérification de connexion
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| Variables
|--------------------------------------------------------------------------
*/

$erreur = "";
$succes = "";

$nom = "";
$poste = "";
$photo = "";
$telephone = "";
$email = "";
$ordre = "";
$actif = 1;


/*
|--------------------------------------------------------------------------
| Traitement du formulaire
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $poste = trim($_POST["poste"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $ordre = trim($_POST["ordre"] ?? "");
    $actif = isset($_POST["actif"]) ? 1 : 0;


    /*
    |--------------------------------------------------------------------------
    | Vérification des champs obligatoires
    |--------------------------------------------------------------------------
    */

    if ($nom === "" || $poste === "") {

        $erreur = "Le nom et le poste sont obligatoires.";

    } else {


        /*
        |--------------------------------------------------------------------------
        | Gestion de la photo
        |--------------------------------------------------------------------------
        */

        if (
            isset($_FILES["photo"]) &&
            $_FILES["photo"]["error"] !== UPLOAD_ERR_NO_FILE
        ) {

            if ($_FILES["photo"]["error"] !== UPLOAD_ERR_OK) {

                $erreur = "Erreur lors de l'envoi de la photo.";

            } else {

                /*
                | Taille maximale : 5 Mo
                */

                $tailleMax = 5 * 1024 * 1024;

                if ($_FILES["photo"]["size"] > $tailleMax) {

                    $erreur = "La photo ne doit pas dépasser 5 Mo.";

                } else {

                    /*
                    | Vérification réelle du type MIME
                    */

                    $finfo = new finfo(FILEINFO_MIME_TYPE);

                    $mime = $finfo->file(
                        $_FILES["photo"]["tmp_name"]
                    );


                    /*
                    | Formats autorisés
                    */

                    $typesAutorises = [
                        "image/jpeg" => "jpg",
                        "image/png"  => "png",
                        "image/webp" => "webp"
                    ];


                    if (!isset($typesAutorises[$mime])) {

                        $erreur =
                            "Format de photo non autorisé. "
                            . "Utilisez JPG, PNG ou WebP.";

                    } else {

                        /*
                        |--------------------------------------------------------------------------
                        | Dossier de destination
                        |--------------------------------------------------------------------------
                        */

                        $dossier = "../uploads/bureau/";


                        /*
                        | Création automatique du dossier
                        */

                        if (!is_dir($dossier)) {

                            mkdir($dossier, 0755, true);

                        }


                        /*
                        |--------------------------------------------------------------------------
                        | Nom unique de la photo
                        |--------------------------------------------------------------------------
                        */

                        $nomFichier =
                            "bureau_" .
                            bin2hex(random_bytes(8)) .
                            "." .
                            $typesAutorises[$mime];


                        $destination =
                            $dossier . $nomFichier;


                        /*
                        |--------------------------------------------------------------------------
                        | Déplacement du fichier
                        |--------------------------------------------------------------------------
                        */

                        if (
                            move_uploaded_file(
                                $_FILES["photo"]["tmp_name"],
                                $destination
                            )
                        ) {

                            /*
                            | Chemin enregistré dans la base
                            */

                            $photo =
                                "uploads/bureau/" . $nomFichier;

                        } else {

                            $erreur =
                                "Impossible d'enregistrer la photo.";

                        }

                    }

                }

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Enregistrement dans la base
        |--------------------------------------------------------------------------
        */

        if ($erreur === "") {

            try {

                $sql = "
                    INSERT INTO bureau_executif
                    (
                        nom,
                        poste,
                        photo,
                        telephone,
                        email,
                        ordre,
                        actif
                    )
                    VALUES
                    (
                        :nom,
                        :poste,
                        :photo,
                        :telephone,
                        :email,
                        :ordre,
                        :actif
                    )
                ";


                $stmt = $pdo->prepare($sql);


                $stmt->execute([

                    ":nom" =>
                        $nom,

                    ":poste" =>
                        $poste,

                    ":photo" =>
                        $photo ?: null,

                    ":telephone" =>
                        $telephone ?: null,

                    ":email" =>
                        $email ?: null,

                    ":ordre" =>
                        $ordre ?: null,

                    ":actif" =>
                        $actif

                ]);


                $succes =
                    "Le membre du bureau a été ajouté avec succès !";


                /*
                | Réinitialisation du formulaire
                */

                $nom = "";
                $poste = "";
                $photo = "";
                $telephone = "";
                $email = "";
                $ordre = "";
                $actif = 1;


            } catch (PDOException $e) {

                $erreur =
                    "Erreur lors de l'ajout : "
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

    <title>Ajouter au bureau - AERL</title>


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

            box-shadow:
                0 5px 20px rgba(0,0,0,0.08);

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

            grid-template-columns:
                repeat(2, 1fr);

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
        select {

            padding: 12px;

            border: 1px solid #d1d5db;

            border-radius: 8px;

            font-size: 15px;

        }


        input:focus,
        select:focus {

            outline: none;

            border-color: #2563eb;

        }


        /*
        |--------------------------------------------------------------------------
        | Champ fichier
        |--------------------------------------------------------------------------
        */

        input[type="file"] {

            padding: 10px;

            background: #ffffff;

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

        }

    </style>

</head>


<body>


<div class="container">


    <div class="top">

        <h1>
            Ajouter un membre du bureau
        </h1>


        <a
            href="bureau.php"
            class="back"
        >
            ← Retour au bureau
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


                <!-- =====================================================
                     NOM
                ====================================================== -->

                <div class="field full">

                    <label>
                        Nom complet *
                    </label>

                    <input
                        type="text"
                        name="nom"
                        value="<?= htmlspecialchars($nom) ?>"
                        placeholder="Ex : Pape Ndiaye"
                        required
                    >

                </div>


                <!-- =====================================================
                     POSTE
                ====================================================== -->

                <div class="field">

                    <label>
                        Poste *
                    </label>

                    <select
                        name="poste"
                        required
                    >

                        <option value="">
                            -- Choisir un poste --
                        </option>


                        <option
                            value="Président"
                            <?= $poste === "Président"
                                ? "selected"
                                : "" ?>
                        >
                            Président
                        </option>


                        <option
                            value="Vice-président"
                            <?= $poste === "Vice-président"
                                ? "selected"
                                : "" ?>
                        >
                            Vice-président
                        </option>


                        <option
                            value="Secrétaire Général"
                            <?= $poste === "Secrétaire Général"
                                ? "selected"
                                : "" ?>
                        >
                            Secrétaire Général
                        </option>


                        <option
                            value="Adjoint Secrétaire Général"
                            <?= $poste === "Adjoint Secrétaire Général"
                                ? "selected"
                                : "" ?>
                        >
                            Adjoint Secrétaire Général
                        </option>


                        <option
                            value="Trésorier"
                            <?= $poste === "Trésorier"
                                ? "selected"
                                : "" ?>
                        >
                            Trésorier
                        </option>


                        <option
                            value="Adjoint Trésorier"
                            <?= $poste === "Adjoint Trésorier"
                                ? "selected"
                                : "" ?>
                        >
                            Adjoint Trésorier
                        </option>


                        <option
                            value="Chargée de Communication"
                            <?= $poste === "Chargée de Communication"
                                ? "selected"
                                : "" ?>
                        >
                            Chargée de Communication
                        </option>


                        <option
                            value="Adjoint Chargée de Communication"
                            <?= $poste === "Adjoint Chargée de Communication"
                                ? "selected"
                                : "" ?>
                        >
                            Adjoint Chargée de Communication
                        </option>


                        <option
                            value="Président Commission d'Organisation"
                            <?= $poste === "Président Commission d'Organisation"
                                ? "selected"
                                : "" ?>
                        >
                            Président Commission d'Organisation
                        </option>


                        <option
                            value="Adjoint PCO"
                            <?= $poste === "Adjoint PCO"
                                ? "selected"
                                : "" ?>
                        >
                            Adjoint PCO
                        </option>


                        <option
                            value="Président Commission Sociale"
                            <?= $poste === "Président Commission Sociale"
                                ? "selected"
                                : "" ?>
                        >
                            Président Commission Sociale
                        </option>


                        <option
                            value="Adjoint PCS"
                            <?= $poste === "Adjoint PCS"
                                ? "selected"
                                : "" ?>
                        >
                            Adjoint PCS
                        </option>


                        <option
                            value="Président Commission Pédagogique"
                            <?= $poste === "Président Commission Pédagogique"
                                ? "selected"
                                : "" ?>
                        >
                            Président Commission Pédagogique
                        </option>


                        <option
                            value="Adjoint PCP"
                            <?= $poste === "Adjoint PCP"
                                ? "selected"
                                : "" ?>
                        >
                            Adjoint PCP
                        </option>


                        <option
                            value="Président Commission Sportive"
                            <?= $poste === "Président Commission Sportive"
                                ? "selected"
                                : "" ?>
                        >
                            Président Commission Sportive
                        </option>


                        <option
                            value="Adjoint Président Commission Sportive"
                            <?= $poste === "Adjoint Président Commission Sportive"
                                ? "selected"
                                : "" ?>
                        >
                            Adjoint Président Commission Sportive
                        </option>


                    </select>

                </div>


                <!-- =====================================================
                     ORDRE
                ====================================================== -->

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


                <!-- =====================================================
                     TELEPHONE
                ====================================================== -->

                <div class="field">

                    <label>
                        Téléphone
                    </label>

                    <input
                        type="text"
                        name="telephone"
                        value="<?= htmlspecialchars($telephone) ?>"
                        placeholder="Ex : 77 123 45 67"
                    >

                </div>


                <!-- =====================================================
                     EMAIL
                ====================================================== -->

                <div class="field">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($email) ?>"
                        placeholder="Ex : contact@aerl.sn"
                    >

                </div>


                <!-- =====================================================
                     PHOTO
                ====================================================== -->

                <div class="field full">

                    <label>
                        Photo du membre
                    </label>

                    <input
                        type="file"
                        name="photo"
                        accept="image/jpeg,image/png,image/webp"
                    >

                </div>


                <!-- =====================================================
                     ACTIF
                ====================================================== -->

                <div class="field">

                    <label class="checkbox">

                        <input
                            type="checkbox"
                            name="actif"
                            <?= $actif
                                ? "checked"
                                : "" ?>
                        >

                        Membre actif

                    </label>

                </div>


            </div>


            <!-- =====================================================
                 BOUTONS
            ====================================================== -->

            <div class="actions">

                <button type="submit">
                    Ajouter au bureau
                </button>


                <a
                    href="bureau.php"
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