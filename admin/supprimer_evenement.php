<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: evenements.php");
    exit;
}

try {

    $sql = "DELETE FROM evenements
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    header("Location: evenements.php");
    exit;

} catch (PDOException $e) {

    die(
        "Impossible de supprimer l'événement : "
        . $e->getMessage()
    );
}

?>