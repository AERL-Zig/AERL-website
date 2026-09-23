<?php

session_start();

require_once "../config/database.php";

/*
|--------------------------------------------------------------------------
| PROTECTION DE LA PAGE
|--------------------------------------------------------------------------
| Si aucun utilisateur n'est connecté, on le renvoie vers login.php.
*/

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| INFORMATIONS DE L'UTILISATEUR CONNECTÉ
|--------------------------------------------------------------------------
*/

$prenom = $_SESSION["user_prenom"] ?? "";
$nom = $_SESSION["user_nom"] ?? "";
$role = $_SESSION["role_nom"] ?? "";


/*
|--------------------------------------------------------------------------
| STATISTIQUES
|--------------------------------------------------------------------------
*/

try {

    // Nombre de membres
    $stmt = $pdo->query(
        "SELECT COUNT(*) AS total FROM membres"
    );

    $totalMembres = $stmt->fetch()["total"];


    // Nombre d'événements
    $stmt = $pdo->query(
        "SELECT COUNT(*) AS total FROM evenements"
    );

    $totalEvenements = $stmt->fetch()["total"];


    // Nombre de présidents
    $stmt = $pdo->query(
        "SELECT COUNT(*) AS total FROM presidents"
    );

    $totalPresidents = $stmt->fetch()["total"];


    // Nombre de membres du bureau
    $stmt = $pdo->query(
        "SELECT COUNT(*) AS total FROM bureau_executif"
    );

    $totalBureau = $stmt->fetch()["total"];


} catch (PDOException $e) {

    $totalMembres = 0;
    $totalEvenements = 0;
    $totalPresidents = 0;
    $totalBureau = 0;

}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Tableau de bord - AERL</title>


    <style>

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        body {

            font-family: Arial, Helvetica, sans-serif;

            background: #f5f7fb;

            color: #333;

        }


        /* =====================================================
           SIDEBAR
        ===================================================== */

        .sidebar {
    position: fixed;
    top: 0;
    left: 0;

    width: 250px;
    height: 100vh;

    background: #0b5ed7;
    color: white;

    overflow-y: auto;
    overflow-x: hidden;

    z-index: 1000;
}


/* Barre de défilement */

.sidebar::-webkit-scrollbar {
    width: 6px;
}

.sidebar::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 10px;
}

.sidebar::-webkit-scrollbar-track {
    background: #172554;
}


/* Logo */

.logo {
    text-align: center;
    margin-bottom: 35px;
}

.logo h1 {
    font-size: 30px;
    margin-bottom: 8px;
    color: white;
}

.logo p {
    font-size: 12px;
    opacity: 0.85;
    line-height: 1.4;
    color: white;
}


/* Menu */

.menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.menu li {
    margin-bottom: 8px;
}

.menu a {
    display: block;

    padding: 12px 15px;

    color: white;
    text-decoration: none;

    border-radius: 8px;

    transition: 0.3s;
}

.menu a:hover {
    background: rgba(255,255,255,0.15);
    color: white;
}

.menu .active {
    background: rgba(255,255,255,0.20);
    color: white;
}


        /* =====================================================
           CONTENU PRINCIPAL
        ===================================================== */

        .main {

            margin-left: 250px;

            min-height: 100vh;

        }


        /* =====================================================
           HEADER
        ===================================================== */

        .header {

            background: white;

            padding: 20px 30px;

            display: flex;

            justify-content: space-between;

            align-items: center;

            box-shadow: 0 2px 8px rgba(0,0,0,0.05);

        }


        .header h2 {

            font-size: 22px;

            color: #222;

        }


        .user {

            text-align: right;

        }


        .user strong {

            display: block;

            color: #222;

        }


        .user span {

            font-size: 13px;

            color: #777;

        }


        /* =====================================================
           CONTENU
        ===================================================== */

        .content {

            padding: 30px;

        }


        .welcome {

            margin-bottom: 30px;

        }


        .welcome h1 {

            font-size: 28px;

            margin-bottom: 8px;

            color: #222;

        }


        .welcome p {

            color: #777;

        }


        /* =====================================================
           CARTES STATISTIQUES
        ===================================================== */

        .stats {

            display: grid;

            grid-template-columns:
                repeat(4, 1fr);

            gap: 20px;

            margin-bottom: 35px;

        }


        .card {

            background: white;

            padding: 25px;

            border-radius: 12px;

            box-shadow:
                0 3px 15px rgba(0,0,0,0.06);

        }


        .card .number {

            font-size: 32px;

            font-weight: bold;

            color: #0b5ed7;

            margin-bottom: 8px;

        }


        .card .label {

            color: #777;

            font-size: 14px;

        }


        /* =====================================================
           ACTIONS RAPIDES
        ===================================================== */

        .section-title {

            font-size: 20px;

            margin-bottom: 20px;

            color: #222;

        }


        .actions {

            display: grid;

            grid-template-columns:
                repeat(3, 1fr);

            gap: 20px;

        }


        .action {

            background: white;

            padding: 25px;

            border-radius: 12px;

            text-decoration: none;

            color: #333;

            box-shadow:
                0 3px 15px rgba(0,0,0,0.06);

            transition: 0.3s;

        }


        .action:hover {

            transform: translateY(-3px);

            box-shadow:
                0 7px 20px rgba(0,0,0,0.1);

        }


        .action h3 {

            margin-bottom: 8px;

            color: #0b5ed7;

        }


        .action p {

            font-size: 14px;

            color: #777;

            line-height: 1.5;

        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 1000px) {

            .stats {

                grid-template-columns:
                    repeat(2, 1fr);

            }

            .actions {

                grid-template-columns:
                    repeat(2, 1fr);

            }

        }


        @media (max-width: 700px) {

            .sidebar {

                position: relative;

                width: 100%;

                height: auto;

            }

            .main {

                margin-left: 0;

            }

            .stats {

                grid-template-columns: 1fr;

            }

            .actions {

                grid-template-columns: 1fr;

            }

            .header {

                flex-direction: column;

                align-items: flex-start;

                gap: 10px;

            }

            .user {

                text-align: left;

            }

        }

    </style>

</head>


<body>


<!-- =========================================================
     MENU LATERAL
========================================================= -->

<aside class="sidebar">

    <div class="logo">

        <h1>AERL</h1>

        <p>
            Administration
        </p>

    </div>


    <ul class="menu">

        <li>

            <a href="dashboard.php" class="active">
                🏠 Tableau de bord
            </a>

        </li>

        <li>

            <a href="membres.php">
                👥 Membres
            </a>

        </li>

        <li>

            <a href="evenements.php">
                📅 Événements
            </a>
            
            <a
            href="categories_evenements.php"
            style="
            display:block;
            margin-top:6px;
            margin-left:25px;
            font-size:13px;
            color:#ffffff;
            text-decoration:none;
            "
            >
               ⚙️ Gérer les catégories
            </a>

        </li>

        <li>

            <a href="presidents.php">
                👤 Présidents
            </a>

        </li>

        <li>

            <a href="bureau.php">
                🏛️ Bureau exécutif
            </a>

        </li>

        <li>

            <a href="Commissions.php">
                📋 Commissions
            </a>

        </li>

        <li>

            <a href="albums.php">
                🖼️ Galerie
            </a>

        </li>

        <li>

            <a href="documents.php">
                📄 Documents
            </a>

        </li>

        <li>
           <a href="informations.php">
           <i class="fas fa-info-circle"></i>
            <span>ℹ️Informations</span>
           </a>

       </li>

        <li>

            <a href="parametres.php">
                ⚙️ Paramètres
            </a>

        </li>

        <li>

            <a href="logout.php">
                🚪 Déconnexion
            </a>

        </li>

    </ul>

</aside>



<!-- =========================================================
     CONTENU PRINCIPAL
========================================================= -->

<main class="main">


    <!-- HEADER -->

    <header class="header">

        <h2>
            Tableau de bord
        </h2>


        <div class="user">

            <strong>
                <?= htmlspecialchars($prenom . " " . $nom) ?>
            </strong>

            <span>
                <?= htmlspecialchars($role) ?>
            </span>

        </div>

    </header>



    <!-- CONTENU -->

    <div class="content">


        <!-- MESSAGE DE BIENVENUE -->

        <div class="welcome">

            <h1>
                Bienvenue 👋
            </h1>

            <p>
                Gérez facilement le contenu et les informations
                de l'AERL depuis cet espace.
            </p>

        </div>



        <!-- STATISTIQUES -->

        <div class="stats">


            <div class="card">

                <div class="number">
                    <?= $totalMembres ?>
                </div>

                <div class="label">
                    Membres
                </div>

            </div>



            <div class="card">

                <div class="number">
                    <?= $totalEvenements ?>
                </div>

                <div class="label">
                    Événements
                </div>

            </div>



            <div class="card">

                <div class="number">
                    <?= $totalPresidents ?>
                </div>

                <div class="label">
                    Présidents
                </div>

            </div>



            <div class="card">

                <div class="number">
                    <?= $totalBureau ?>
                </div>

                <div class="label">
                    Membres du bureau
                </div>

            </div>


        </div>



        <!-- ACTIONS RAPIDES -->

        <h2 class="section-title">
            Gestion rapide
        </h2>


        <div class="actions">


            <a href="membres.php" class="action">

                <h3>
                    👥 Membres
                </h3>

                <p>
                    Ajouter, modifier ou consulter
                    les membres de l'amicale.
                </p>

            </a>



            <a href="evenements.php" class="action">

                <h3>
                    📅 Événements
                </h3>

                <p>
                    Publier et gérer les événements
                    de l'AERL.
                </p>

            </a>



            <a href="albums.php" class="action">

                <h3>
                    🖼️ Galerie
                </h3>

                <p>
                    Ajouter et gérer les photos
                    des activités de l'amicale.
                </p>

            </a>



            <a href="documents.php" class="action">

                <h3>
                    📄 Documents
                </h3>

                <p>
                    Gérer les statuts, rapports,
                    PV et autres documents.
                </p>

            </a>



            <a href="presidents.php" class="action">

                <h3>
                    👤 Présidents</h3>

                <p>
                    Gérer l'historique des présidents
                    de l'AERL.
                </p>

            </a>

            <a href="utilisateurs.php" class="action">

                <h3>
                  👤 Gestion des administrateurs
                </h3>

            </a>



            <a href="parametres.php" class="action">

                <h3>
                    ⚙️ Paramètres
                </h3>

                <p>
                    Modifier les informations générales
                    du site.
                </p>

            </a>


        </div>


    </div>

</main>


</body>

</html>