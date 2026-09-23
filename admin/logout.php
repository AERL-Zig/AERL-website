<?php

session_start();

require_once "../config/database.php";


// Récupérer l'identifiant de l'utilisateur connecté
$userId = $_SESSION["user_id"] ?? null;


// Enregistrer la déconnexion dans le journal
if ($userId !== null) {

    try {

        $sql = "INSERT INTO journal_activites
                (
                    utilisateur_id,
                    action,
                    table_concernee,
                    description,
                    adresse_ip
                )
                VALUES
                (
                    :utilisateur_id,
                    'deconnexion',
                    'utilisateurs',
                    'Déconnexion de l’espace administration',
                    :adresse_ip
                )";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ":utilisateur_id" => $userId,
            ":adresse_ip" => $_SERVER["REMOTE_ADDR"] ?? null
        ]);

    } catch (PDOException $e) {

        // On ne bloque pas la déconnexion
        // si l'enregistrement du journal échoue.

    }

}


// Supprimer toutes les données de session
$_SESSION = [];


// Supprimer le cookie de session
if (ini_get("session.use_cookies")) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}


// Détruire complètement la session
session_destroy();


// Retourner vers la page de connexion
header("Location: login.php");
exit;

?>