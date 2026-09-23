<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: albums.php");
    exit;
}


try {

    /*
    |--------------------------------------------------------------------------
    | RÉCUPÉRER LES PHOTOS DE L'ALBUM
    |--------------------------------------------------------------------------
    */

    $sql = "SELECT photo
            FROM galerie
            WHERE album_id = :album_id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":album_id" => $id
    ]);

    $photos = $stmt->fetchAll();


    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER L'ALBUM
    |--------------------------------------------------------------------------
    |
    | La base possède ON DELETE CASCADE pour galerie.album_id.
    | Les lignes de la galerie seront donc supprimées automatiquement.
    |
    */

    $sql = "DELETE FROM albums
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);


    /*
    |--------------------------------------------------------------------------
    | SUPPRIMER LES FICHIERS PHYSIQUES
    |--------------------------------------------------------------------------
    */

    foreach ($photos as $photo) {

        if (!empty($photo["photo"])) {

            $chemin = "../" . $photo["photo"];

            if (file_exists($chemin)) {

                unlink($chemin);

            }

        }

    }


    header("Location: albums.php");
    exit;


} catch (PDOException $e) {

    die(
        "Impossible de supprimer l'album : "
        . $e->getMessage()
    );

}

?>