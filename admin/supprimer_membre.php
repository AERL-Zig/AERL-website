<?php

session_start();

require_once "../config/database.php";


/*
|--------------------------------------------------------------------------
| PROTECTION
|--------------------------------------------------------------------------
*/

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| RÉCUPÉRER L'ID
|--------------------------------------------------------------------------
*/

$id = $_GET["id"] ?? null;


if (!$id || !is_numeric($id)) {

    header("Location: membres.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| SUPPRESSION
|--------------------------------------------------------------------------
*/

try {

    $sql = "DELETE FROM membres
            WHERE id = :id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id
    ]);

} catch (PDOException $e) {

    die(
        "Impossible de supprimer ce membre : "
        . $e->getMessage()
    );

}


/*
|--------------------------------------------------------------------------
| RETOUR
|--------------------------------------------------------------------------
*/

header("Location: membres.php");

exit;

?>