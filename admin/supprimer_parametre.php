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


/*
|--------------------------------------------------------------------------
| Récupération de l'ID
|--------------------------------------------------------------------------
*/

$id = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);

if (!$id) {
    header("Location: parametres.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Vérifier que le paramètre existe
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT id
    FROM parametres
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ":id" => $id
]);

$parametre = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$parametre) {
    header("Location: parametres.php");
    exit;
}


/*
|--------------------------------------------------------------------------
| Suppression
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        DELETE FROM parametres
        WHERE id = :id
    ");

    $stmt->execute([
        ":id" => $id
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
            'suppression',
            'parametres',
            'Suppression des paramètres du site',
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

    die(
        "Erreur lors de la suppression : " .
        htmlspecialchars($e->getMessage())
    );

}