<?php

session_start();

require_once "../config/database.php";


// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


// Variables
$erreur = "";
$succes = "";


// Traitement du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $matricule = trim($_POST["matricule"] ?? "");
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $sexe = $_POST["sexe"] ?? null;
    $date_naissance = $_POST["date_naissance"] ?? null;
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $departement = trim($_POST["departement"] ?? "");
    $niveau = trim($_POST["niveau"] ?? "");
    
    // IMPORTANT :
    // Le vrai nom de la colonne dans la base est annee_universitaire
    $annee_universitaire = trim($_POST["annee_universitaire"] ?? "");
    
    $statut = $_POST["statut"] ?? "Actif";


    // Vérification des champs obligatoires
    if ($matricule === "" || $nom === "" || $prenom === "") {

        $erreur = "Veuillez remplir les champs obligatoires.";

    } else {

        try {

            $sql = "INSERT INTO membres
                    (
                        matricule,
                        nom,
                        prenom,
                        sexe,
                        date_naissance,
                        telephone,
                        email,
                        departement,
                        niveau,
                        annee_universitaire,
                        statut
                    )
                    VALUES
                    (
                        :matricule,
                        :nom,
                        :prenom,
                        :sexe,
                        :date_naissance,
                        :telephone,
                        :email,
                        :departement,
                        :niveau,
                        :annee_universitaire,
                        :statut
                    )";


            $stmt = $pdo->prepare($sql);


            $stmt->execute([

                ":matricule" => $matricule,
                ":nom" => $nom,
                ":prenom" => $prenom,
                ":sexe" => $sexe ?: null,
                ":date_naissance" => $date_naissance ?: null,
                ":telephone" => $telephone ?: null,
                ":email" => $email ?: null,
                ":departement" => $departement ?: null,
                ":niveau" => $niveau ?: null,
                ":annee_universitaire" => $annee_universitaire ?: null,
                ":statut" => $statut

            ]);


            $succes = "Le membre a été ajouté avec succès !";


            // Vider les champs après l'ajout
            $matricule = "";
            $nom = "";
            $prenom = "";
            $sexe = "";
            $date_naissance = "";
            $telephone = "";
            $email = "";
            $departement = "";
            $niveau = "";
            $annee_universitaire = "";


        } catch (PDOException $e) {

            // Vérifier si le matricule existe déjà
            if ($e->getCode() == "23000") {

                $erreur = "Ce matricule existe déjà. Veuillez en utiliser un autre.";

            } else {

                $erreur = "Erreur lors de l'ajout du membre : "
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

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Ajouter un membre - AERL</title>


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

            max-width: 1000px;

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

            font-size: 28px;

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

            border-radius: 14px;

            padding: 30px;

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


        .field.full {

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


        .required {

            color: #dc2626;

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

            font-size: 15px;

            cursor: pointer;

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

            .field.full {

                grid-column: auto;

            }

        }

    </style>

</head>


<body>


<div class="container">


    <div class="top">

        <h1>Ajouter un membre</h1>

        <a href="membres.php" class="back">
            ← Retour aux membres
        </a>

    </div>


    <div class="card">


        <?php if ($succes !== ""): ?>

            <div class="message success">

                <?= htmlspecialchars($succes) ?>

            </div>

        <?php endif; ?>


        <?php if ($erreur !== ""): ?>

            <div class="message error">

                <?= htmlspecialchars($erreur) ?>

            </div>

        <?php endif; ?>


        <form method="POST">


            <div class="grid">


                <div class="field">

                    <label>
                        Matricule <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="matricule"
                        value="<?= htmlspecialchars($matricule ?? '') ?>"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Nom <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="nom"
                        value="<?= htmlspecialchars($nom ?? '') ?>"
                        required
                    >

                </div>


                <div class="field">

                    <label>
                        Prénom <span class="required">*</span>
                    </label>

                    <input
                        type="text"
                        name="prenom"
                        value="<?= htmlspecialchars($prenom ?? '') ?>"
                        required
                    >

                </div>


                <div class="field">

                    <label>Sexe</label>

                    <select name="sexe">

                        <option value="">-- Sélectionner --</option>

                        <option
                            value="Masculin"
                            <?= (($sexe ?? '') === 'Masculin') ? 'selected' : '' ?>
                        >
                            Masculin
                        </option>

                        <option
                            value="Feminin"
                            <?= (($sexe ?? '') === 'Feminin') ? 'selected' : '' ?>
                        >
                            Féminin
                        </option>

                    </select>

                </div>


                <div class="field">

                    <label>Date de naissance</label>

                    <input
                        type="date"
                        name="date_naissance"
                        value="<?= htmlspecialchars($date_naissance ?? '') ?>"
                    >

                </div>


                <div class="field">

                    <label>Téléphone</label>

                    <input
                        type="text"
                        name="telephone"
                        value="<?= htmlspecialchars($telephone ?? '') ?>"
                    >

                </div>


                <div class="field">

                    <label>Email</label>

                    <input
                        type="email"
                        name="email"
                        value="<?= htmlspecialchars($email ?? '') ?>"
                    >

                </div>


                <div class="field">

                    <label>Département</label>

                    <input
                        type="text"
                        name="departement"
                        value="<?= htmlspecialchars($departement ?? '') ?>"
                    >

                </div>


                <div class="field">

                    <label>Niveau</label>

                    <input
                        type="text"
                        name="niveau"
                        placeholder="Ex : L1, L2, L3, M1..."
                        value="<?= htmlspecialchars($niveau ?? '') ?>"
                    >

                </div>


                <div class="field">

                    <label>Année universitaire</label>

                    <input
                        type="text"
                        name="annee_universitaire"
                        placeholder="Ex : 2025-2026"
                        value="<?= htmlspecialchars($annee_universitaire ?? '') ?>"
                    >

                </div>


                <div class="field">

                    <label>Statut</label>

                    <select name="statut">

                        <option
                            value="Actif"
                            <?= (($statut ?? 'Actif') === 'Actif') ? 'selected' : '' ?>
                        >
                            Actif
                        </option>

                        <option
                            value="Inactif"
                            <?= (($statut ?? '') === 'Inactif') ? 'selected' : '' ?>
                        >
                            Inactif
                        </option>

                    </select>

                </div>


            </div>


            <div class="actions">

                <button type="submit">
                    Ajouter le membre
                </button>

                <a href="membres.php" class="cancel">
                    Annuler
                </a>

            </div>


        </form>


    </div>


</div>


</body>

</html>