<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/*
|--------------------------------------------------------------------------
| Vérification de connexion
|--------------------------------------------------------------------------
*/
function est_connecte(): bool
{
    return isset($_SESSION['utilisateur_id']);
}

/*
|--------------------------------------------------------------------------
| Protection d'une page
|--------------------------------------------------------------------------
*/
function exiger_connexion(): void
{
    if (!est_connecte()) {
        header('Location: login.php');
        exit;
    }
}

/*
|--------------------------------------------------------------------------
| Récupérer l'utilisateur connecté
|--------------------------------------------------------------------------
*/
function utilisateur_connecte(): ?array
{
    if (!est_connecte()) {
        return null;
    }

    return [
        'id' => $_SESSION['utilisateur_id'] ?? null,
        'nom' => $_SESSION['utilisateur_nom'] ?? '',
        'prenom' => $_SESSION['utilisateur_prenom'] ?? '',
        'email' => $_SESSION['utilisateur_email'] ?? '',
        'role' => $_SESSION['utilisateur_role'] ?? '',
        'role_id' => $_SESSION['utilisateur_role_id'] ?? null
    ];
}

/*
|--------------------------------------------------------------------------
| Vérifier un rôle
|--------------------------------------------------------------------------
*/
function a_role(string $role): bool
{
    return isset($_SESSION['utilisateur_role'])
        && $_SESSION['utilisateur_role'] === $role;
}

/*
|--------------------------------------------------------------------------
| Vérifier plusieurs rôles
|--------------------------------------------------------------------------
*/
function a_un_des_roles(array $roles): bool
{
    if (!isset($_SESSION['utilisateur_role'])) {
        return false;
    }

    return in_array($_SESSION['utilisateur_role'], $roles, true);
}