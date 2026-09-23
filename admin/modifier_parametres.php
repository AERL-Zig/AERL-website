<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";


if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Paramètres invalides.");
}

$id = (int) $_GET["id"];


$stmt = $pdo->prepare("
    SELECT
        id,
        nom_amicale,
        slogan,
        logo,
        banniere,
        email,
        telephone,
        adresse,
        facebook,
        instagram,
        linkedin,
        youtube,
        whatsapp,
        couleur_principale,
        couleur_secondaire
    FROM parametres
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$parametres = $stmt->fetch();


if (!$parametres) {
    die("Configuration introuvable.");
}


$erreur = "";


/* =========================================================
   VALEURS DU FORMULAIRE
   ========================================================= */

$nom_amicale = $parametres["nom_amicale"];
$slogan = $parametres["slogan"];
$email = $parametres["email"];
$telephone = $parametres["telephone"];
$adresse = $parametres["adresse"];
$facebook = $parametres["facebook"];
$instagram = $parametres["instagram"];
$linkedin = $parametres["linkedin"];
$youtube = $parametres["youtube"];
$whatsapp = $parametres["whatsapp"];
$couleur_principale = $parametres["couleur_principale"];
$couleur_secondaire = $parametres["couleur_secondaire"];


/* =========================================================
   TRAITEMENT
   ========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom_amicale = trim($_POST["nom_amicale"] ?? "");
    $slogan = trim($_POST["slogan"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $adresse = trim($_POST["adresse"] ?? "");
    $facebook = trim($_POST["facebook"] ?? "");
    $instagram = trim($_POST["instagram"] ?? "");
    $linkedin = trim($_POST["linkedin"] ?? "");
    $youtube = trim($_POST["youtube"] ?? "");
    $whatsapp = trim($_POST["whatsapp"] ?? "");
    $couleur_principale = trim($_POST["couleur_principale"] ?? "");
    $couleur_secondaire = trim($_POST["couleur_secondaire"] ?? "");


    if ($nom_amicale === "") {

        $erreur = "Le nom de l'amicale est obligatoire.";

    } elseif (
        $email !== ""
        && !filter_var($email, FILTER_VALIDATE_EMAIL)
    ) {

        $erreur = "L'adresse email n'est pas valide.";

    } elseif (
        !preg_match(
            '/^#[0-9A-Fa-f]{6}$/',
            $couleur_principale
        )
    ) {

        $erreur =
            "La couleur principale doit être au format #RRGGBB.";

    } elseif (
        !preg_match(
            '/^#[0-9A-Fa-f]{6}$/',
            $couleur_secondaire
        )
    ) {

        $erreur =
            "La couleur secondaire doit être au format #RRGGBB.";

    } else {

        try {

            /* =============================================
               UPLOAD LOGO
               ============================================= */

            $logo = $parametres["logo"];

            if (
                isset($_FILES["logo"])
                && $_FILES["logo"]["error"] !== UPLOAD_ERR_NO_FILE
            ) {

                if (
                    $_FILES["logo"]["error"]
                    !== UPLOAD_ERR_OK
                ) {

                    throw new Exception(
                        "Erreur lors de l'envoi du logo."
                    );
                }


                if ($_FILES["logo"]["size"] > 5 * 1024 * 1024) {

                    throw new Exception(
                        "Le logo ne doit pas dépasser 5 Mo."
                    );
                }


                $tmp = $_FILES["logo"]["tmp_name"];


                $finfo = new finfo(FILEINFO_MIME_TYPE);

                $mime = $finfo->file($tmp);


                $typesAutorises = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];


                if (!isset($typesAutorises[$mime])) {

                    throw new Exception(
                        "Format de logo non autorisé. Utilisez JPG, PNG ou WEBP."
                    );
                }


                if (@getimagesize($tmp) === false) {

                    throw new Exception(
                        "Le fichier envoyé n'est pas une image valide."
                    );
                }


                $dossier = "../uploads/parametres/";

                if (!is_dir($dossier)) {

                    mkdir(
                        $dossier,
                        0755,
                        true
                    );
                }


                $extension = $typesAutorises[$mime];

                $nomFichier =
                    "logo_" .
                    uniqid("", true) .
                    "." .
                    $extension;


                $destination =
                    $dossier .
                    $nomFichier;


                if (!move_uploaded_file(
                    $tmp,
                    $destination
                )) {

                    throw new Exception(
                        "Impossible d'enregistrer le logo."
                    );
                }


                /*
                 * Suppression de l'ancien logo
                 */

                if (!empty($logo)) {

                    $ancienLogo =
                        "../" . $logo;

                    if (
                        file_exists($ancienLogo)
                        && is_file($ancienLogo)
                    ) {

                        unlink($ancienLogo);
                    }
                }


                $logo =
                    "uploads/parametres/" .
                    $nomFichier;
            }


            /* =============================================
               UPLOAD BANNIÈRE
               ============================================= */

            $banniere = $parametres["banniere"];


            if (
                isset($_FILES["banniere"])
                && $_FILES["banniere"]["error"]
                    !== UPLOAD_ERR_NO_FILE
            ) {

                if (
                    $_FILES["banniere"]["error"]
                    !== UPLOAD_ERR_OK
                ) {

                    throw new Exception(
                        "Erreur lors de l'envoi de la bannière."
                    );
                }


                if (
                    $_FILES["banniere"]["size"]
                    > 8 * 1024 * 1024
                ) {

                    throw new Exception(
                        "La bannière ne doit pas dépasser 8 Mo."
                    );
                }


                $tmp =
                    $_FILES["banniere"]["tmp_name"];


                $finfo =
                    new finfo(FILEINFO_MIME_TYPE);


                $mime =
                    $finfo->file($tmp);


                $typesAutorises = [
                    "image/jpeg" => "jpg",
                    "image/png" => "png",
                    "image/webp" => "webp"
                ];


                if (!isset($typesAutorises[$mime])) {

                    throw new Exception(
                        "Format de bannière non autorisé."
                    );
                }


                if (@getimagesize($tmp) === false) {

                    throw new Exception(
                        "La bannière envoyée n'est pas une image valide."
                    );
                }


                $dossier =
                    "../uploads/parametres/";


                if (!is_dir($dossier)) {

                    mkdir(
                        $dossier,
                        0755,
                        true
                    );
                }


                $extension =
                    $typesAutorises[$mime];


                $nomFichier =
                    "banniere_" .
                    uniqid("", true) .
                    "." .
                    $extension;


                $destination =
                    $dossier .
                    $nomFichier;


                if (!move_uploaded_file(
                    $tmp,
                    $destination
                )) {

                    throw new Exception(
                        "Impossible d'enregistrer la bannière."
                    );
                }


                /*
                 * Suppression de l'ancienne bannière
                 */

                if (!empty($banniere)) {

                    $ancienneBanniere =
                        "../" . $banniere;

                    if (
                        file_exists($ancienneBanniere)
                        && is_file($ancienneBanniere)
                    ) {

                        unlink($ancienneBanniere);
                    }
                }


                $banniere =
                    "uploads/parametres/" .
                    $nomFichier;
            }


            /* =============================================
               MISE À JOUR
               ============================================= */

            $stmtUpdate = $pdo->prepare("
                UPDATE parametres
                SET
                    nom_amicale = ?,
                    slogan = ?,
                    logo = ?,
                    banniere = ?,
                    email = ?,
                    telephone = ?,
                    adresse = ?,
                    facebook = ?,
                    instagram = ?,
                    linkedin = ?,
                    youtube = ?,
                    whatsapp = ?,
                    couleur_principale = ?,
                    couleur_secondaire = ?
                WHERE id = ?
            ");


            $stmtUpdate->execute([
                $nom_amicale,
                $slogan !== "" ? $slogan : null,
                $logo !== "" ? $logo : null,
                $banniere !== "" ? $banniere : null,
                $email !== "" ? $email : null,
                $telephone !== "" ? $telephone : null,
                $adresse !== "" ? $adresse : null,
                $facebook !== "" ? $facebook : null,
                $instagram !== "" ? $instagram : null,
                $linkedin !== "" ? $linkedin : null,
                $youtube !== "" ? $youtube : null,
                $whatsapp !== "" ? $whatsapp : null,
                $couleur_principale,
                $couleur_secondaire,
                $id
            ]);


            header("Location: parametres.php");
            exit;


        } catch (Exception $e) {

            $erreur =
                $e->getMessage();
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

    <title>Modifier les paramètres - AERL</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;

            font-family: Arial, Helvetica, sans-serif;

            background: #f4f7fb;

            color: #1f2937;
        }


        .container {
            width: 92%;

            max-width: 900px;

            margin: 40px auto;
        }


        .card {
            background: white;

            padding: 32px;

            border-radius: 16px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 8px 25px rgba(15, 23, 42, 0.08);
        }


        h1 {
            margin-top: 0;

            color: #1e3a8a;
        }


        .description {
            color: #64748b;

            margin-bottom: 30px;
        }


        .form-group {
            margin-bottom: 20px;
        }


        label {
            display: block;

            margin-bottom: 7px;

            font-size: 14px;

            font-weight: bold;
        }


        input,
        textarea {
            width: 100%;

            padding: 12px;

            border: 1px solid #cbd5e1;

            border-radius: 8px;

            font-family: inherit;

            font-size: 14px;
        }


        textarea {
            min-height: 100px;

            resize: vertical;
        }


        input:focus,
        textarea:focus {
            outline: none;

            border-color: #2563eb;

            box-shadow:
                0 0 0 3px rgba(37, 99, 235, 0.10);
        }


        .form-grid {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 20px;
        }


        .full {
            grid-column: 1 / -1;
        }


        .section-title {
            margin-top: 30px;

            margin-bottom: 18px;

            padding-bottom: 8px;

            border-bottom: 1px solid #e5e7eb;

            color: #1e3a8a;

            font-size: 18px;
        }


        .color-group {
            display: flex;

            gap: 10px;

            align-items: center;
        }


        .color-picker {
            width: 55px;

            height: 44px;

            padding: 3px;

            cursor: pointer;
        }


        .color-text {
            flex: 1;
        }


        .current-image {
            margin-top: 10px;

            padding: 10px;

            background: #f8fafc;

            border-radius: 8px;

            border: 1px solid #e5e7eb;
        }


        .current-image img {
            max-width: 180px;

            max-height: 110px;

            object-fit: contain;
        }


        .current-banner img {
            width: 100%;

            max-height: 160px;

            object-fit: cover;

            border-radius: 8px;
        }


        .hint {
            margin-top: 6px;

            color: #64748b;

            font-size: 12px;
        }


        .message-erreur {
            background: #fee2e2;

            color: #991b1b;

            padding: 12px 15px;

            border-radius: 8px;

            margin-bottom: 20px;
        }


        .buttons {
            display: flex;

            gap: 10px;

            margin-top: 30px;
        }


        .btn {
            display: inline-block;

            border: none;

            cursor: pointer;

            padding: 11px 17px;

            border-radius: 7px;

            text-decoration: none;

            font-size: 14px;

            font-weight: bold;
        }


        .btn-save {
            background: #1e3a8a;

            color: white;
        }


        .btn-save:hover {
            background: #2563eb;
        }


        .btn-cancel {
            background: #e5e7eb;

            color: #1f2937;
        }


        .btn-cancel:hover {
            background: #d1d5db;
        }


        @media (max-width: 700px) {

            .form-grid {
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


    <div class="card">


        <h1>
            Modifier les paramètres du site
        </h1>


        <p class="description">
            Modifiez les informations générales qui seront utilisées
            par le site public de l'AERL.
        </p>


        <?php if ($erreur !== ""): ?>

            <div class="message-erreur">

                <?= htmlspecialchars($erreur) ?>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            enctype="multipart/form-data"
        >


            <!-- =============================================
                 IDENTITÉ
                 ============================================= -->

            <h2 class="section-title">
                🏢 Identité
            </h2>


            <div class="form-grid">


                <div class="form-group full">

                    <label for="nom_amicale">
                        Nom de l'amicale *
                    </label>

                    <input
                        type="text"
                        id="nom_amicale"
                        name="nom_amicale"
                        value="<?= htmlspecialchars(
                            $nom_amicale
                        ) ?>"
                        required
                    >

                </div>


                <div class="form-group full">

                    <label for="slogan">
                        Slogan
                    </label>

                    <input
                        type="text"
                        id="slogan"
                        name="slogan"
                        value="<?= htmlspecialchars(
                            $slogan ?? ""
                        ) ?>"
                    >

                </div>


            </div>


            <!-- =============================================
                 CONTACT
                 ============================================= -->

            <h2 class="section-title">
                📞 Coordonnées
            </h2>


            <div class="form-grid">


                <div class="form-group">

                    <label for="email">
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= htmlspecialchars(
                            $email ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="telephone">
                        Téléphone
                    </label>

                    <input
                        type="text"
                        id="telephone"
                        name="telephone"
                        value="<?= htmlspecialchars(
                            $telephone ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group full">

                    <label for="adresse">
                        Adresse
                    </label>

                    <textarea
                        id="adresse"
                        name="adresse"
                    ><?= htmlspecialchars(
                        $adresse ?? ""
                    ) ?></textarea>

                </div>


            </div>


            <!-- =============================================
                 RÉSEAUX
                 ============================================= -->

            <h2 class="section-title">
                🌐 Réseaux sociaux
            </h2>


            <div class="form-grid">


                <div class="form-group">

                    <label for="facebook">
                        Facebook
                    </label>

                    <input
                        type="url"
                        id="facebook"
                        name="facebook"
                        placeholder="https://..."
                        value="<?= htmlspecialchars(
                            $facebook ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="instagram">
                        Instagram
                    </label>

                    <input
                        type="url"
                        id="instagram"
                        name="instagram"
                        placeholder="https://..."
                        value="<?= htmlspecialchars(
                            $instagram ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="linkedin">
                        LinkedIn
                    </label>

                    <input
                        type="url"
                        id="linkedin"
                        name="linkedin"
                        placeholder="https://..."
                        value="<?= htmlspecialchars(
                            $linkedin ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="youtube">
                        YouTube
                    </label>

                    <input
                        type="url"
                        id="youtube"
                        name="youtube"
                        placeholder="https://..."
                        value="<?= htmlspecialchars(
                            $youtube ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label for="whatsapp">
                        WhatsApp
                    </label>

                    <input
                        type="text"
                        id="whatsapp"
                        name="whatsapp"
                        placeholder="https://wa.me/..."
                        value="<?= htmlspecialchars(
                            $whatsapp ?? ""
                        ) ?>"
                    >

                </div>


            </div>


            <!-- =============================================
                 APPARENCE
                 ============================================= -->

            <h2 class="section-title">
                🎨 Apparence
            </h2>


            <div class="form-grid">


                <div class="form-group">

                    <label for="couleur_principale">
                        Couleur principale
                    </label>


                    <div class="color-group">

                        <input
                            type="color"
                            id="couleur_principale_picker"
                            class="color-picker"
                            value="<?= htmlspecialchars(
                                $couleur_principale
                            ) ?>"
                        >


                        <input
                            type="text"
                            id="couleur_principale"
                            name="couleur_principale"
                            class="color-text"
                            value="<?= htmlspecialchars(
                                $couleur_principale
                            ) ?>"
                            pattern="^#[0-9A-Fa-f]{6}$"
                            required
                        >

                    </div>

                </div>


                <div class="form-group">

                    <label for="couleur_secondaire">
                        Couleur secondaire
                    </label>


                    <div class="color-group">

                        <input
                            type="color"
                            id="couleur_secondaire_picker"
                            class="color-picker"
                            value="<?= htmlspecialchars(
                                $couleur_secondaire
                            ) ?>"
                        >


                        <input
                            type="text"
                            id="couleur_secondaire"
                            name="couleur_secondaire"
                            class="color-text"
                            value="<?= htmlspecialchars(
                                $couleur_secondaire
                            ) ?>"
                            pattern="^#[0-9A-Fa-f]{6}$"
                            required
                        >

                    </div>

                </div>


            </div>


            <!-- =============================================
                 IMAGES
                 ============================================= -->

            <h2 class="section-title">
                🖼️ Images
            </h2>


            <div class="form-grid">


                <div class="form-group">

                    <label for="logo">
                        Logo
                    </label>

                    <input
                        type="file"
                        id="logo"
                        name="logo"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <div class="hint">
                        JPG, PNG ou WEBP — maximum 5 Mo.
                    </div>


                    <?php if (!empty($parametres["logo"])): ?>

                        <div class="current-image">

                            <p>
                                Logo actuel :
                            </p>

                            <img
                                src="../<?= htmlspecialchars(
                                    $parametres["logo"]
                                ) ?>"
                                alt="Logo actuel"
                            >

                        </div>

                    <?php endif; ?>

                </div>


                <div class="form-group">

                    <label for="banniere">
                        Bannière
                    </label>

                    <input
                        type="file"
                        id="banniere"
                        name="banniere"
                        accept=".jpg,.jpeg,.png,.webp"
                    >

                    <div class="hint">
                        JPG, PNG ou WEBP — maximum 8 Mo.
                    </div>


                    <?php if (!empty($parametres["banniere"])): ?>

                        <div class="current-image current-banner">

                            <p>
                                Bannière actuelle :
                            </p>

                            <img
                                src="../<?= htmlspecialchars(
                                    $parametres["banniere"]
                                ) ?>"
                                alt="Bannière actuelle"
                            >

                        </div>

                    <?php endif; ?>

                </div>


            </div>


            <!-- =============================================
                 BOUTONS
                 ============================================= -->

            <div class="buttons">


                <a
                    href="parametres.php"
                    class="btn btn-cancel"
                >
                    Annuler
                </a>


                <button
                    type="submit"
                    class="btn btn-save"
                >
                    Enregistrer les modifications
                </button>


            </div>


        </form>


    </div>


</div>


<script>

/*
 * Synchronisation des sélecteurs de couleur
 * avec les champs texte.
 */

const principalPicker =
    document.getElementById(
        "couleur_principale_picker"
    );

const principalText =
    document.getElementById(
        "couleur_principale"
    );


principalPicker.addEventListener(
    "input",
    function () {

        principalText.value =
            principalPicker.value;

    }
);


principalText.addEventListener(
    "input",
    function () {

        if (
            /^#[0-9A-Fa-f]{6}$/.test(
                principalText.value
            )
        ) {

            principalPicker.value =
                principalText.value;

        }

    }
);


const secondairePicker =
    document.getElementById(
        "couleur_secondaire_picker"
    );

const secondaireText =
    document.getElementById(
        "couleur_secondaire"
    );


secondairePicker.addEventListener(
    "input",
    function () {

        secondaireText.value =
            secondairePicker.value;

    }
);


secondaireText.addEventListener(
    "input",
    function () {

        if (
            /^#[0-9A-Fa-f]{6}$/.test(
                secondaireText.value
            )
        ) {

            secondairePicker.value =
                secondaireText.value;

        }

    }
);

</script>


</body>

</html>