<?php

session_start();

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| Vérification de connexion
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$message = "";
$success = "";

/*
|--------------------------------------------------------------------------
| Vérifier si une configuration existe déjà
|--------------------------------------------------------------------------
*/

$stmt = $pdo->query("
    SELECT id
    FROM parametres
    ORDER BY id ASC
    LIMIT 1
");

$configurationExistante = $stmt->fetch(PDO::FETCH_ASSOC);

if ($configurationExistante) {

    header(
        "Location: modifier_parametre.php?id=" .
        (int) $configurationExistante["id"]
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| Traitement du formulaire
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom_amicale = trim($_POST["nom_amicale"] ?? "");
    $slogan = trim($_POST["slogan"] ?? "");
    $logo = trim($_POST["logo"] ?? "");
    $banniere = trim($_POST["banniere"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $adresse = trim($_POST["adresse"] ?? "");
    $facebook = trim($_POST["facebook"] ?? "");
    $instagram = trim($_POST["instagram"] ?? "");
    $linkedin = trim($_POST["linkedin"] ?? "");
    $youtube = trim($_POST["youtube"] ?? "");
    $whatsapp = trim($_POST["whatsapp"] ?? "");
    $couleur_principale = trim($_POST["couleur_principale"] ?? "#1e3a8a");
    $couleur_secondaire = trim($_POST["couleur_secondaire"] ?? "#3b82f6");


    if ($nom_amicale === "") {

        $message = "Le nom de l'amicale est obligatoire.";

    } else {

        try {

            $sql = "
                INSERT INTO parametres
                (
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
                )
                VALUES
                (
                    :nom_amicale,
                    :slogan,
                    :logo,
                    :banniere,
                    :email,
                    :telephone,
                    :adresse,
                    :facebook,
                    :instagram,
                    :linkedin,
                    :youtube,
                    :whatsapp,
                    :couleur_principale,
                    :couleur_secondaire
                )
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":nom_amicale" => $nom_amicale,
                ":slogan" => $slogan ?: null,
                ":logo" => $logo ?: null,
                ":banniere" => $banniere ?: null,
                ":email" => $email ?: null,
                ":telephone" => $telephone ?: null,
                ":adresse" => $adresse ?: null,
                ":facebook" => $facebook ?: null,
                ":instagram" => $instagram ?: null,
                ":linkedin" => $linkedin ?: null,
                ":youtube" => $youtube ?: null,
                ":whatsapp" => $whatsapp ?: null,
                ":couleur_principale" => $couleur_principale ?: "#1e3a8a",
                ":couleur_secondaire" => $couleur_secondaire ?: "#3b82f6"
            ]);


            /*
            |--------------------------------------------------------------------------
            | Journal d'activité
            |--------------------------------------------------------------------------
            */

            $journal = $pdo->prepare("
                INSERT INTO journal_activites
                (
                    utilisateur_id,
                    action,
                    table_concernee,
                    description,
                    adresse_ip
                )
                VALUES
                (
                    :utilisateur_id,
                    'ajout',
                    'parametres',
                    'Création des paramètres du site',
                    :adresse_ip
                )
            ");

            $journal->execute([
                ":utilisateur_id" => $_SESSION["user_id"],
                ":adresse_ip" => $_SERVER["REMOTE_ADDR"] ?? null
            ]);


            header("Location: parametres.php");
            exit;

        } catch (PDOException $e) {

            $message =
                "Erreur lors de l'enregistrement : " .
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

    <title>Ajouter les paramètres - AERL</title>

    <link
        rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    >

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f6f9;
        }

        .container {
            width: min(1000px, 94%);
            margin: 40px auto;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.08);
        }

        h1 {
            color: #0b5ed7;
            margin-top: 0;
        }

        .intro {
            color: #666;
            margin-bottom: 25px;
        }

        .message {
            background: #ffe5e5;
            color: #b02a37;
            padding: 13px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 5px;
        }

        .full {
            grid-column: 1 / -1;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            color: #333;
        }

        input,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #d8dde5;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
        }

        textarea {
            min-height: 110px;
            resize: vertical;
        }

        input:focus,
        textarea:focus {
            border-color: #0b5ed7;
        }

        input[type="color"] {
            height: 45px;
            padding: 4px;
            cursor: pointer;
        }

        .actions {
            margin-top: 30px;
            display: flex;
            gap: 10px;
        }

        button,
        .btn {
            padding: 12px 18px;
            border-radius: 8px;
            border: none;
            text-decoration: none;
            font-weight: bold;
            cursor: pointer;
        }

        button {
            background: #0b5ed7;
            color: white;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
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
            <i class="fas fa-cogs"></i>
            Ajouter les paramètres du site
        </h1>

        <p class="intro">
            Configurez les informations générales de l'AERL.
        </p>


        <?php if ($message): ?>

            <div class="message">
                <?= htmlspecialchars($message) ?>
            </div>

        <?php endif; ?>


        <form method="POST">

            <div class="form-grid">


                <div class="form-group full">

                    <label>
                        Nom de l'amicale *
                    </label>

                    <input
                        type="text"
                        name="nom_amicale"
                        required
                        value="<?= htmlspecialchars(
                            $_POST["nom_amicale"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group full">

                    <label>
                        Slogan
                    </label>

                    <input
                        type="text"
                        name="slogan"
                        value="<?= htmlspecialchars(
                            $_POST["slogan"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Logo
                    </label>

                    <input
                        type="text"
                        name="logo"
                        placeholder="images/logo.png"
                        value="<?= htmlspecialchars(
                            $_POST["logo"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Bannière
                    </label>

                    <input
                        type="text"
                        name="banniere"
                        placeholder="images/banniere.jpg"
                        value="<?= htmlspecialchars(
                            $_POST["banniere"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Email
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars(
                            $_POST["email"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Téléphone
                    </label>

                    <input
                        type="text"
                        name="telephone"
                        value="<?= htmlspecialchars(
                            $_POST["telephone"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group full">

                    <label>
                        Adresse
                    </label>

                    <textarea
                        name="adresse"
                    ><?= htmlspecialchars(
                        $_POST["adresse"] ?? ""
                    ) ?></textarea>

                </div>


                <div class="form-group">

                    <label>
                        Facebook
                    </label>

                    <input
                        type="url"
                        name="facebook"
                        value="<?= htmlspecialchars(
                            $_POST["facebook"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Instagram
                    </label>

                    <input
                        type="url"
                        name="instagram"
                        value="<?= htmlspecialchars(
                            $_POST["instagram"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        LinkedIn
                    </label>

                    <input
                        type="url"
                        name="linkedin"
                        value="<?= htmlspecialchars(
                            $_POST["linkedin"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        YouTube
                    </label>

                    <input
                        type="url"
                        name="youtube"
                        value="<?= htmlspecialchars(
                            $_POST["youtube"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        WhatsApp
                    </label>

                    <input
                        type="text"
                        name="whatsapp"
                        value="<?= htmlspecialchars(
                            $_POST["whatsapp"] ?? ""
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Couleur principale
                    </label>

                    <input
                        type="color"
                        name="couleur_principale"
                        value="<?= htmlspecialchars(
                            $_POST["couleur_principale"]
                            ?? "#1e3a8a"
                        ) ?>"
                    >

                </div>


                <div class="form-group">

                    <label>
                        Couleur secondaire
                    </label>

                    <input
                        type="color"
                        name="couleur_secondaire"
                        value="<?= htmlspecialchars(
                            $_POST["couleur_secondaire"]
                            ?? "#3b82f6"
                        ) ?>"
                    >

                </div>

            </div>


            <div class="actions">

                <button type="submit">

                    <i class="fas fa-save"></i>
                    Enregistrer

                </button>

                <a
                    href="parametres.php"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-arrow-left"></i>
                    Annuler

                </a>

            </div>

        </form>

    </div>

</div>

</body>
</html>