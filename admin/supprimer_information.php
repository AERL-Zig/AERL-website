<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";


/* =========================================================
   VÉRIFICATION DE L'ID
   ========================================================= */

if (
    !isset($_GET["id"])
    || !is_numeric($_GET["id"])
) {
    die("Information invalide.");
}


$id = (int) $_GET["id"];


/* =========================================================
   VÉRIFIER QUE L'INFORMATION EXISTE
   ========================================================= */

$stmt = $pdo->prepare("
    SELECT id
    FROM informations
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$information = $stmt->fetch();


if (!$information) {

    die("Information introuvable.");

}


/* =========================================================
   SUPPRESSION
   ========================================================= */

$stmtDelete = $pdo->prepare("
    DELETE FROM informations
    WHERE id = ?
");

$stmtDelete->execute([$id]);


/* =========================================================
   RETOUR
   ========================================================= */

header("Location: informations.php");
exit;