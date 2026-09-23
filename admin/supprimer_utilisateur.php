<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}


$id = (int) ($_GET["id"] ?? 0);


/*
|--------------------------------------------------------------------------
| VÉRIFICATION ID
|--------------------------------------------------------------------------
*/

if ($id <= 0) {

    header(
        "Location: utilisateurs.php?message=" .
        urlencode("Utilisateur invalide.") .
        "&type=error"
    );

    exit;
}


/*
|--------------------------------------------------------------------------
| EMPÊCHER LA SUPPRESSION DE SON PROPRE COMPTE
|--------------------------------------------------------------------------
*/

if ($id === (int) $_SESSION["user_id"]) {

    header(
        "Location: utilisateurs.php?message=" .
        urlencode("Vous ne pouvez pas supprimer votre propre compte.") .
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
        u.id,
        u.nom,
        u.prenom,
        u.email,
        u.role_id,
        r.nom AS role_nom
    FROM utilisateurs u
    INNER JOIN roles r
        ON u.role_id = r.id
    WHERE u.id = ?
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
| PROTECTION DU SUPER ADMIN
|--------------------------------------------------------------------------
*/

if ($utilisateur["role_nom"] === "Super Admin") {

    $stmtCount = $pdo->query("
        SELECT COUNT(*)
        FROM utilisateurs u
        INNER JOIN roles r
            ON u.role_id = r.id
        WHERE r.nom = 'Super Admin'
    ");

    $nombreSuperAdmins =
        (int) $stmtCount->fetchColumn();


    if ($nombreSuperAdmins <= 1) {

        header(
            "Location: utilisateurs.php?message=" .
            urlencode(
                "Le dernier Super Admin ne peut pas être supprimé."
            ) .
            "&type=error"
        );

        exit;
    }
}


/*
|--------------------------------------------------------------------------
| SUPPRESSION
|--------------------------------------------------------------------------
*/

try {

    $stmtDelete = $pdo->prepare("
        DELETE FROM utilisateurs
        WHERE id = ?
    ");

    $stmtDelete->execute([$id]);


    header(
        "Location: utilisateurs.php?message=" .
        urlencode(
            "L'utilisateur " .
            $utilisateur["prenom"] .
            " " .
            $utilisateur["nom"] .
            " a été supprimé avec succès."
        ) .
        "&type=success"
    );

    exit;

} catch (PDOException $e) {

    header(
        "Location: utilisateurs.php?message=" .
        urlencode(
            "Impossible de supprimer cet utilisateur."
        ) .
        "&type=error"
    );

    exit;
}