<?php

session_start();

require_once "../config/database.php";


// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


// Récupérer l'identifiant
$id = $_GET["id"] ?? null;


if (!$id || !is_numeric($id)) {

    header("Location: bureau.php");
    exit;

}


// Récupérer le membre
try {

    $sql = "SELECT *
            FROM bureau_executif
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $membre = $stmt->fetch();


    if (!$membre) {

        die("Membre du bureau introuvable.");

    }

} catch (PDOException $e) {

    die(
        "Erreur lors de la récupération : "
        . $e->getMessage()
    );

}


// Pré-remplir les variables
$nom = $membre["nom"] ?? "";
$poste = $membre["poste"] ?? "";
$photo = $membre["photo"] ?? "";
$telephone = $membre["telephone"] ?? "";
$email = $membre["email"] ?? "";
$ordre = $membre["ordre"] ?? "";
$actif = $membre["actif"] ?? 1;

$erreur = "";
$succes = "";


// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $poste = trim($_POST["poste"] ?? "");
    $photo = trim($_POST["photo"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $ordre = trim($_POST["ordre"] ?? "");
    $actif = isset($_POST["actif"]) ? 1 : 0;


    if ($nom === "" || $poste === "") {

        $erreur =
            "Le nom et le poste sont obligatoires.";

    } else {

        try {

            $sql = "UPDATE bureau_executif SET

                        nom = :nom,
                        poste = :poste,
                        photo = :photo,
                        telephone = :telephone,
                        email = :email,
                        ordre = :ordre,
                        actif = :actif

                    WHERE id = :id";


            $stmt = $pdo->prepare($sql);


            $stmt->execute([

                ":nom" => $nom,
                ":poste" => $poste,
                ":photo" => $photo ?: null,
                ":telephone" => $telephone ?: null,
                ":email" => $email ?: null,
                ":ordre" => $ordre ?: null,
                ":actif" => $actif,
                ":id" => $id

            ]);


            $succes =
                "Le membre du bureau a été modifié avec succès !";


        } catch (PDOException $e) {

            $erreur =
                "Erreur lors de la modification : "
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

    <title>Modifier le bureau - AERL</title>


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

        <h1>Modifier le membre du bureau</h1>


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


        <form method="POST">


            <div class="grid">


                <div class="field full">

                    <label>Nom complet *</label>

                    <input
                        type="text"
                        name="nom"
                        value="<?= htmlspecialchars($nom) ?>"
                        required
                    >

                </div>


                <div class="field">

                    <label>Poste *</label>

                    <select name="poste" required>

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
                            value="Secrétaire Général Adjoint"
                            <?= $poste === "Secrétaire Général Adjoint"
                                ? "selected"
                                : "" ?>
                        >
                            Secrétaire Général Adjoint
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
                            value="Trésorier Adjoint"
                            <?= $poste === "Trésorier Adjoint"
                                ? "selected"
                                : "" ?>
                        >
                            Trésorier Adjoint
                        </option>


                        <option
                            value="Communication"
                            <?= $poste === "Communication"
                                ? "selected"
                                : "" ?>
                        >
                            Communication
                        </option>


                        <option
                            value="Communication Adjoint"
                            <?= $poste === "Communication Adjoint"
                                ? "selected"
                                : "" ?>
                        >
                            Communication Adjoint
                        </option>


                        <option
                            value="Organisation"
                            <?= $poste === "Organisation"
                                ? "selected"
                                : "" ?>
                        >
                            Organisation
                        </option>


                        <option
                            value="Organisation Adjoint"
                            <?= $poste === "Organisation Adjoint"
                                ? "selected"
                                : "" ?>
                        >
                            Organisation Adjoint
                        </option>

                    </select>

                </div>


                <div class="field">

                    <label>Ordre d'affichage</label>

                    <input
                        type="number"
                        name="ordre"
                        value="<?= htmlspecialchars($ordre) ?>"
                        min="1"
                    >

                </div>


                <div class="field">

                    <label>Téléphone</label>

                    <input
                        type="text"
                        name="telephone"
                        value="<?= htmlspecialchars($telephone) ?>"
                    >

                </div>


                <div class="field">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($email) ?>"
                    >

                </div>


                <div class="field full">

                    <label>Chemin de la photo</label>

                    <input
                        type="text"
                        name="photo"
                        value="<?= htmlspecialchars($photo) ?>"
                        placeholder="Ex : images/bureau/president.jpg"
                    >

                </div>


                <div class="field">

                    <label class="checkbox">

                        <input
                            type="checkbox"
                            name="actif"
                            <?= $actif ? "checked" : "" ?>
                        >

                        Membre actif

                    </label>

                </div>


            </div>


            <div class="actions">

                <button type="submit">
                    Enregistrer les modifications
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