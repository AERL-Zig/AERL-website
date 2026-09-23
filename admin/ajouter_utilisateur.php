<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}


$erreurs = [];

$nom = "";
$prenom = "";
$email = "";
$telephone = "";
$role_id = "";
$actif = 1;


/*
|--------------------------------------------------------------------------
| RÉCUPÉRATION DES RÔLES
|--------------------------------------------------------------------------
*/

$stmtRoles = $pdo->query("
    SELECT id, nom, description
    FROM roles
    ORDER BY id ASC
");

$roles = $stmtRoles->fetchAll(PDO::FETCH_ASSOC);


/*
|--------------------------------------------------------------------------
| TRAITEMENT DU FORMULAIRE
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $role_id = (int) ($_POST["role_id"] ?? 0);
    $mot_de_passe = $_POST["mot_de_passe"] ?? "";
    $confirmation = $_POST["confirmation"] ?? "";
    $actif = isset($_POST["actif"]) ? 1 : 0;


    /*
    |--------------------------------------------------------------------------
    | VALIDATIONS
    |--------------------------------------------------------------------------
    */

    if ($nom === "") {
        $erreurs[] = "Le nom est obligatoire.";
    }

    if ($prenom === "") {
        $erreurs[] = "Le prénom est obligatoire.";
    }

    if ($email === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "Veuillez saisir une adresse email valide.";
    }

    if ($role_id <= 0) {
        $erreurs[] = "Veuillez sélectionner un rôle.";
    }

    if (strlen($mot_de_passe) < 8) {
        $erreurs[] = "Le mot de passe doit contenir au moins 8 caractères.";
    }

    if ($mot_de_passe !== $confirmation) {
        $erreurs[] = "Les deux mots de passe ne correspondent pas.";
    }


    /*
    |--------------------------------------------------------------------------
    | VÉRIFICATION EMAIL
    |--------------------------------------------------------------------------
    */

    if (empty($erreurs)) {

        $stmtEmail = $pdo->prepare("
            SELECT id
            FROM utilisateurs
            WHERE email = ?
            LIMIT 1
        ");

        $stmtEmail->execute([$email]);

        if ($stmtEmail->fetch()) {
            $erreurs[] = "Cette adresse email est déjà utilisée.";
        }
    }


    /*
    |--------------------------------------------------------------------------
    | VÉRIFICATION DU RÔLE
    |--------------------------------------------------------------------------
    */

    if (empty($erreurs)) {

        $stmtRole = $pdo->prepare("
            SELECT id
            FROM roles
            WHERE id = ?
            LIMIT 1
        ");

        $stmtRole->execute([$role_id]);

        if (!$stmtRole->fetch()) {
            $erreurs[] = "Le rôle sélectionné est invalide.";
        }
    }


    /*
    |--------------------------------------------------------------------------
    | INSERTION
    |--------------------------------------------------------------------------
    */

    if (empty($erreurs)) {

        try {

            $motDePasseHash = password_hash(
                $mot_de_passe,
                PASSWORD_DEFAULT
            );


            $stmt = $pdo->prepare("
                INSERT INTO utilisateurs (
                    role_id,
                    nom,
                    prenom,
                    email,
                    mot_de_passe,
                    telephone,
                    actif
                )
                VALUES (?, ?, ?, ?, ?, ?, ?)
            ");


            $stmt->execute([
                $role_id,
                $nom,
                $prenom,
                $email,
                $motDePasseHash,
                $telephone !== "" ? $telephone : null,
                $actif
            ]);


            header(
                "Location: utilisateurs.php?message=" .
                urlencode("L'utilisateur a été ajouté avec succès.") .
                "&type=success"
            );

            exit;

        } catch (PDOException $e) {

            $erreurs[] =
                "Une erreur est survenue lors de l'ajout de l'utilisateur.";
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

    <title>Ajouter un administrateur - AERL</title>

    <link
        rel="stylesheet"
        href="../style.css"
    >

    <style>

        .admin-form-page {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .form-card {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            box-sizing: border-box;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 6px;
        }

        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-save {
            border: none;
            padding: 12px 20px;
            background: #1e3a8a;
            color: #ffffff;
            border-radius: 6px;
            cursor: pointer;
        }

        .btn-cancel {
            display: inline-block;
            padding: 12px 20px;
            background: #6b7280;
            color: #ffffff;
            text-decoration: none;
            border-radius: 6px;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .alert-error ul {
            margin: 0;
        }

        .password-info {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox-group input {
            width: auto;
        }

    </style>

</head>

<body>


<div class="admin-form-page">

    <div class="form-card">

        <h2>
            👤 Ajouter un administrateur
        </h2>

        <p>
            Créer un nouveau compte utilisateur.
        </p>


        <?php if (!empty($erreurs)): ?>

            <div class="alert-error">

                <ul>

                    <?php foreach ($erreurs as $erreur): ?>

                        <li>
                            <?= htmlspecialchars(
                                $erreur,
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>
                        </li>

                    <?php endforeach; ?>

                </ul>

            </div>

        <?php endif; ?>


        <form
            method="POST"
            action="ajouter_utilisateur.php"
        >


            <div class="form-group">

                <label for="nom">
                    Nom *
                </label>

                <input
                    type="text"
                    id="nom"
                    name="nom"
                    value="<?= htmlspecialchars($nom, ENT_QUOTES, "UTF-8") ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="prenom">
                    Prénom *
                </label>

                <input
                    type="text"
                    id="prenom"
                    name="prenom"
                    value="<?= htmlspecialchars($prenom, ENT_QUOTES, "UTF-8") ?>"
                    required
                >

            </div>


            <div class="form-group">

                <label for="email">
                    Adresse email *
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= htmlspecialchars($email, ENT_QUOTES, "UTF-8") ?>"
                    required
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
                    value="<?= htmlspecialchars($telephone, ENT_QUOTES, "UTF-8") ?>"
                >

            </div>


            <div class="form-group">

                <label for="role_id">
                    Rôle *
                </label>

                <select
                    id="role_id"
                    name="role_id"
                    required
                >

                    <option value="">
                        -- Sélectionner un rôle --
                    </option>

                    <?php foreach ($roles as $role): ?>

                        <option
                            value="<?= (int) $role["id"] ?>"
                            <?= (int) $role_id === (int) $role["id"] ? "selected" : "" ?>
                        >

                            <?= htmlspecialchars(
                                $role["nom"],
                                ENT_QUOTES,
                                "UTF-8"
                            ) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div class="form-group">

                <label for="mot_de_passe">
                    Mot de passe *
                </label>

                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >

                <p class="password-info">
                    Minimum 8 caractères.
                </p>

            </div>


            <div class="form-group">

                <label for="confirmation">
                    Confirmer le mot de passe *
                </label>

                <input
                    type="password"
                    id="confirmation"
                    name="confirmation"
                    minlength="8"
                    required
                    autocomplete="new-password"
                >

            </div>


            <div class="form-group checkbox-group">

                <input
                    type="checkbox"
                    id="actif"
                    name="actif"
                    value="1"
                    <?= $actif ? "checked" : "" ?>
                >

                <label for="actif">
                    Compte actif
                </label>

            </div>


            <div class="form-actions">

                <button
                    type="submit"
                    class="btn-save"
                >
                    Ajouter l'administrateur
                </button>

                <a
                    href="utilisateurs.php"
                    class="btn-cancel"
                >
                    Annuler
                </a>

            </div>


        </form>

    </div>

</div>


</body>

</html>