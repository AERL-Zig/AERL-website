<?php

session_start();

require_once "../config/database.php";


// Vérifier la connexion
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


// Récupérer l'identifiant
$id = $_GET["id"] ?? null;


if (!$id || !is_numeric($id)) {

    header("Location: bureau.php");
    exit;

}


try {

    $sql = "DELETE FROM bureau_executif
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);


} catch (PDOException $e) {

    die(
        "Impossible de supprimer ce membre du bureau : "
        . $e->getMessage()
    );

}


header("Location: bureau.php");

exit;

?>