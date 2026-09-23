<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Document invalide.");
}

$id = (int) $_GET["id"];

$stmt = $pdo->prepare("
    SELECT id, titre, fichier
    FROM documents
    WHERE id = ?
    LIMIT 1
");

$stmt->execute([$id]);

$document = $stmt->fetch();

if (!$document) {
    die("Document introuvable.");
}

$chemin = "../" . $document["fichier"];

if (!file_exists($chemin)) {
    die("Le fichier demandé n'existe plus sur le serveur.");
}

/*
 * Incrémentation du nombre de téléchargements
 */
$stmtUpdate = $pdo->prepare("
    UPDATE documents
    SET telechargements = telechargements + 1
    WHERE id = ?
");

$stmtUpdate->execute([$id]);

/*
 * Préparation du téléchargement
 */
$nomFichier = basename($chemin);

$extension = strtolower(pathinfo($nomFichier, PATHINFO_EXTENSION));

$types = [
    "pdf"  => "application/pdf",
    "doc"  => "application/msword",
    "docx" => "application/vnd.openxmlformats-officedocument.wordprocessingml.document",
    "xls"  => "application/vnd.ms-excel",
    "xlsx" => "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet"
];

$contentType = $types[$extension] ?? "application/octet-stream";

/*
 * Nettoyage des éventuels buffers
 */
while (ob_get_level()) {
    ob_end_clean();
}

header("Content-Description: File Transfer");
header("Content-Type: " . $contentType);
header('Content-Disposition: attachment; filename="' . $nomFichier . '"');
header("Content-Length: " . filesize($chemin));
header("Cache-Control: no-cache, must-revalidate");
header("Pragma: public");

readfile($chemin);
exit;