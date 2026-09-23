<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;
$album_id = $_GET["album_id"] ?? null;

if (
    !$id ||
    !is_numeric($id) ||
    !$album_id ||
    !is_numeric($album_id)
) {
    header("Location: albums.php");
    exit;
}


try {

    $sql = "DELETE FROM galerie
            WHERE id = :id
            AND album_id = :album_id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id,
        ":album_id" => $album_id
    ]);

    header(
        "Location: photos_album.php?id="
        . $album_id
    );

    exit;

} catch (PDOException $e) {

    die(
        "Impossible de supprimer la photo : "
        . $e->getMessage()
    );
}

?>