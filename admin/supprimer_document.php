<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: documents.php");
    exit;
}

try {

    /*
    |--------------------------------------------------------------------------
    | Récupérer le fichier avant suppression
    |--------------------------------------------------------------------------
    */

    $sql = "SELECT fichier
            FROM documents
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    $document = $stmt->fetch();


    if (!$document) {

        header("Location: documents.php");
        exit;

    }


    /*
    |--------------------------------------------------------------------------
    | Supprimer le document de la base
    |--------------------------------------------------------------------------
    */

    $sql = "DELETE FROM documents
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);


    /*
    |--------------------------------------------------------------------------
    | Supprimer également le fichier physique
    |--------------------------------------------------------------------------
    */

    if (!empty($document["fichier"])) {

        $chemin = "../" . $document["fichier"];

        if (file_exists($chemin)) {

            unlink($chemin);

        }
    }


    header("Location: documents.php");
    exit;

} catch (PDOException $e) {

    die(
        "Impossible de supprimer le document : "
        . $e->getMessage()
    );
}

?>