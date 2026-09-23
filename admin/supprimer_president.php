<?php

session_start();

require_once "../config/database.php";


// Vérifier que l'utilisateur est connecté
if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


// Récupérer l'identifiant
$id = $_GET["id"] ?? null;


// Vérifier l'identifiant
if (!$id || !is_numeric($id)) {

    header("Location: presidents.php");
    exit;

}


try {

    // Supprimer le président
    $sql = "DELETE FROM presidents
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);


} catch (PDOException $e) {

    die(
        "Impossible de supprimer ce président : "
        . $e->getMessage()
    );

}


// Retourner à la liste
header("Location: presidents.php");

exit;

?>