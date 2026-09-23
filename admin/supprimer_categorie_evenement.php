<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {
    header("Location: categories_evenements.php");
    exit;
}

try {

    $sql = "DELETE FROM categories_evenements
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

    header("Location: categories_evenements.php");
    exit;

} catch (PDOException $e) {

    /*
    Une catégorie utilisée par un événement
    ne peut pas être supprimée à cause de
    la clé étrangère de la base de données.
    */

    if ($e->getCode() == "23000") {

        die(
            "Impossible de supprimer cette catégorie car "
            . "elle est utilisée par un ou plusieurs événements."
        );

    }

    die(
        "Impossible de supprimer la catégorie : "
        . $e->getMessage()
    );
}

?>