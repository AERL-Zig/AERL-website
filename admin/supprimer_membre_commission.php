<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

$id = $_GET["id"] ?? null;
$commission_id = $_GET["commission_id"] ?? null;

if (
    !$id ||
    !is_numeric($id) ||
    !$commission_id ||
    !is_numeric($commission_id)
) {
    header("Location: commissions.php");
    exit;
}

try {

    $sql = "DELETE FROM membres_commission
            WHERE id = :id
            AND commission_id = :commission_id";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":id" => $id,
        ":commission_id" => $commission_id
    ]);

    header(
        "Location: gerer_membres_commission.php?id="
        . $commission_id
    );

    exit;

} catch (PDOException $e) {

    die(
        "Impossible de retirer le membre : "
        . $e->getMessage()
    );
}

?>