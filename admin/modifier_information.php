<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";


/* =========================================================
   VÉRIFICATION DE L'ID
   ========================================================= */

if (
    !isset($_GET["id"])
    || !is_numeric($_GET["id"])
) {
    die("Information invalide.");
}


$id = (int) $_GET["id"];


/* =========================================================
   RÉCUPÉRATION
   ========================================================= */

$stmt = $pdo->prepare("
    SELECT
        id,
        section,
        contenu
    FROM informations
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$information = $stmt->fetch();


if (!$information) {

    die("Information introuvable.");

}


$erreur = "";


/* =========================================================
   MODIFICATION
   ========================================================= */

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $section = trim($_POST["section"] ?? "");
    $contenu = trim($_POST["contenu"] ?? "");


    if ($section === "" || $contenu === "") {

        $erreur =
            "Veuillez remplir tous les champs obligatoires.";

    } else {

        try {

            $stmtUpdate = $pdo->prepare("
                UPDATE informations
                SET
                    section = ?,
                    contenu = ?
                WHERE id = ?
            ");


            $stmtUpdate->execute([
                $section,
                $contenu,
                $id
            ]);


            header("Location: informations.php");
            exit;


        } catch (PDOException $e) {

            $erreur =
                "Une erreur est survenue lors de la modification.";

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

    <title>Modifier une information - AERL</title>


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

            max-width: 850px;

            margin: 45px auto;
        }


        .card {

            background: white;

            padding: 35px;

            border-radius: 16px;

            box-shadow:
                0 8px 25px rgba(15, 23, 42, 0.08);

            border: 1px solid #e5e7eb;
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

            font-weight: bold;

            font-size: 14px;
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

            min-height: 260px;

            resize: vertical;
        }


        input:focus,
        textarea:focus {

            outline: none;

            border-color: #2563eb;

            box-shadow:
                0 0 0 3px rgba(37, 99, 235, 0.10);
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

            margin-top: 25px;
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


        .btn-enregistrer {

            background: #1e3a8a;

            color: white;
        }


        .btn-enregistrer:hover {

            background: #2563eb;
        }


        .btn-annuler {

            background: #e5e7eb;

            color: #1f2937;
        }


        .btn-annuler:hover {

            background: #d1d5db;
        }

    </style>

</head>


<body>


<div class="container">


    <div class="card">


        <h1>
            Modifier une information
        </h1>


        <p class="description">
            Modifiez le contenu de la section sélectionnée.
        </p>


        <?php if ($erreur !== ""): ?>

            <div class="message-erreur">

                <?= htmlspecialchars($erreur) ?>

            </div>

        <?php endif; ?>


        <form method="POST">


            <div class="form-group">

                <label for="section">
                    Section *
                </label>


                <input
                    type="text"
                    id="section"
                    name="section"
                    value="<?= htmlspecialchars(
                        $_POST["section"]
                        ?? $information["section"]
                    ) ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="contenu">
                    Contenu *
                </label>


                <textarea
                    id="contenu"
                    name="contenu"
                    required
                ><?= htmlspecialchars(
                    $_POST["contenu"]
                    ?? $information["contenu"]
                ) ?></textarea>

            </div>


            <div class="buttons">


                <a
                    href="informations.php"
                    class="btn btn-annuler"
                >
                    Annuler
                </a>


                <button
                    type="submit"
                    class="btn btn-enregistrer"
                >
                    Enregistrer les modifications
                </button>


            </div>


        </form>


    </div>


</div>


</body>

</html>