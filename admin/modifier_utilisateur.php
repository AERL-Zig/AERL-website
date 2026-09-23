<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}


$erreurs = [];

$id = (int) ($_GET["id"] ?? $_POST["id"] ?? 0);

if ($id <= 0) {

    header(
        "Location: utilisateurs.php?message=" .
        urlencode("Utilisateur introuvable.") .
        "&type=error"
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| RÉCUPÉRER L'UTILISATEUR
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        role_id,
        nom,
        prenom,
        email,
        telephone,
        actif
    FROM utilisateurs
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);


if (!$utilisateur) {

    header(
        "Location: utilisateurs.php?message=" .
        urlencode("Utilisateur introuvable.") .
        "&type=error"
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| RÔLES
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
| VALEURS INITIALES
|--------------------------------------------------------------------------
*/

$nom = $utilisateur["nom"];
$prenom = $utilisateur["prenom"];
$email = $utilisateur["email"];
$telephone = $utilisateur["telephone"];
$role_id = (int) $utilisateur["role_id"];
$actif = (int) $utilisateur["actif"];


/*
|--------------------------------------------------------------------------
| TRAITEMENT
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $role_id = (int) ($_POST["role_id"] ?? 0);
    $nouveauMotDePasse = $_POST["mot_de_passe"] ?? "";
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


    /*
    |--------------------------------------------------------------------------
    | MOT DE PASSE
    |--------------------------------------------------------------------------
    */

    if ($nouveauMotDePasse !== "") {

        if (strlen($nouveauMotDePasse) < 8) {

            $erreurs[] =
                "Le nouveau mot de passe doit contenir au moins 8 caractères.";

        }

        if ($nouveauMotDePasse !== $confirmation) {

            $erreurs[] =
                "Les deux mots de passe ne correspondent pas.";

        }

    }


    /*
    |--------------------------------------------------------------------------
    | EMAIL UNIQUE
    |--------------------------------------------------------------------------
    */

    if (empty($erreurs)) {

        $stmtEmail = $pdo->prepare("
            SELECT id
            FROM utilisateurs
            WHERE email = ?
            AND id <> ?
            LIMIT 1
        ");

        $stmtEmail->execute([
            $email,
            $id
        ]);

        if ($stmtEmail->fetch()) {

            $erreurs[] =
                "Cette adresse email est déjà utilisée par un autre utilisateur.";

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

            $erreurs[] =
                "Le rôle sélectionné est invalide.";

        }
    }


    /*
    |--------------------------------------------------------------------------
    | EMPÊCHER LA DÉSACTIVATION DU DERNIER SUPER ADMIN
    |--------------------------------------------------------------------------
    */

    if (
        empty($erreurs) &&
        $actif === 0
    ) {

        $stmtCurrentRole = $pdo->prepare("
            SELECT r.nom
            FROM utilisateurs u
            INNER JOIN roles r
                ON u.role_id = r.id
            WHERE u.id = ?
            LIMIT 1
        ");

        $stmtCurrentRole->execute([$id]);

        $currentRole = $stmtCurrentRole->fetchColumn();


        if ($currentRole === "Super Admin") {

            $stmtCountSuperAdmin = $pdo->query("
                SELECT COUNT(*)
                FROM utilisateurs u
                INNER JOIN roles r
                    ON u.role_id = r.id
                WHERE r.nom = 'Super Admin'
                AND u.actif = 1
            ");

            $nombreSuperAdmins =
                (int) $stmtCountSuperAdmin->fetchColumn();


            if ($nombreSuperAdmins <= 1) {

                $erreurs[] =
                    "Le dernier Super Admin ne peut pas être désactivé.";

            }
        }
    }


    /*
    |--------------------------------------------------------------------------
    | MODIFICATION
    |--------------------------------------------------------------------------
    */

    if (empty($erreurs)) {

        try {

            if ($nouveauMotDePasse !== "") {

                $hash = password_hash(
                    $nouveauMotDePasse,
                    PASSWORD_DEFAULT
                );


                $stmtUpdate = $pdo->prepare("
                    UPDATE utilisateurs
                    SET
                        role_id = ?,
                        nom = ?,
                        prenom = ?,
                        email = ?,
                        mot_de_passe = ?,
                        telephone = ?,
                        actif = ?
                    WHERE id = ?
                ");


                $stmtUpdate->execute([
                    $role_id,
                    $nom,
                    $prenom,
                    $email,
                    $hash,
                    $telephone !== "" ? $telephone : null,
                    $actif,
                    $id
                ]);

            } else {

                $stmtUpdate = $pdo->prepare("
                    UPDATE utilisateurs
                    SET
                        role_id = ?,
                        nom = ?,
                        prenom = ?,
                        email = ?,
                        telephone = ?,
                        actif = ?
                    WHERE id = ?
                ");


                $stmtUpdate->execute([
                    $role_id,
                    $nom,
                    $prenom,
                    $email,
                    $telephone !== "" ? $telephone : null,
                    $actif,
                    $id
                ]);
            }


            /*
            |--------------------------------------------------------------------------
            | SI L'UTILISATEUR MODIFIE SON PROPRE COMPTE
            |--------------------------------------------------------------------------
            */

            if ($id === (int) $_SESSION["user_id"]) {

                $_SESSION["nom"] = $nom;
                $_SESSION["prenom"] = $prenom;
                $_SESSION["email"] = $email;
                $_SESSION["role_id"] = $role_id;


                $stmtRoleName = $pdo->prepare("
                    SELECT nom
                    FROM roles
                    WHERE id = ?
                    LIMIT 1
                ");

                $stmtRoleName->execute([$role_id]);

                $roleNom = $stmtRoleName->fetchColumn();

                $_SESSION["role_nom"] = $roleNom;
            }


            header(
                "Location: utilisateurs.php?message=" .
                urlencode("L'utilisateur a été modifié avec succès.") .
                "&type=success"
            );

            exit;

        } catch (PDOException $e) {

            $erreurs[] =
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

    <title>Modifier un administrateur - AERL</title>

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

        .current-info {
            background: #f3f4f6;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

    </style>

</head>

<body>


<div class="admin-form-page">

    <div class="form-card">

        <h2>
            ✏️ Modifier l'administrateur
        </h2>


        <div class="current-info">

            <strong>
                Compte :
            </strong>

            <?= htmlspecialchars(
                $prenom . " " . $nom,
                ENT_QUOTES,
                "UTF-8"
            ) ?>

        </div>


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
            action="modifier_utilisateur.php?id=<?= $id ?>"
        >

            <input
                type="hidden"
                name="id"
                value="<?= $id ?>"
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
                    value="<?= htmlspecialchars(
                        $telephone ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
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

                    <?php foreach ($roles as $role): ?>

                        <option
                            value="<?= (int) $role["id"] ?>"
                            <?= $role_id === (int) $role["id"] ? "selected" : "" ?>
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
                    Nouveau mot de passe
                </label>

                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    minlength="8"
                    autocomplete="new-password"
                >

                <p class="password-info">
                    Laissez vide pour conserver le mot de passe actuel.
                    Sinon, minimum 8 caractères.
                </p>

            </div>


            <div class="form-group">

                <label for="confirmation">
                    Confirmer le nouveau mot de passe
                </label>

                <input
                    type="password"
                    id="confirmation"
                    name="confirmation"
                    minlength="8"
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
                    Enregistrer les modifications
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