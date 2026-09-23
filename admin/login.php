<?php

session_start();

require_once "../config/database.php";

$message = "";

// =====================================================
// SI L'UTILISATEUR EST DÉJÀ CONNECTÉ
// =====================================================

if (isset($_SESSION["user_id"])) {
    header("Location: dashboard.php");
    exit;
}


// =====================================================
// TRAITEMENT DU FORMULAIRE
// =====================================================

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $motDePasse = $_POST["mot_de_passe"] ?? "";

    // Vérification des champs
    if ($email === "" || $motDePasse === "") {

        $message = "Veuillez remplir tous les champs.";

    } else {

        try {

            // =====================================================
            // RECHERCHE DE L'UTILISATEUR
            // =====================================================

            $sql = "
                SELECT
                    u.id,
                    u.nom,
                    u.prenom,
                    u.email,
                    u.mot_de_passe,
                    u.actif,
                    r.id AS role_id,
                    r.nom AS role_nom
                FROM utilisateurs u
                INNER JOIN roles r
                    ON u.role_id = r.id
                WHERE u.email = :email
                LIMIT 1
            ";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ":email" => $email
            ]);

            $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);


            // =====================================================
            // VÉRIFICATION DE L'UTILISATEUR
            // =====================================================

            if (!$utilisateur) {

                $message = "Email ou mot de passe incorrect.";

            } elseif (!$utilisateur["actif"]) {

                $message = "Votre compte est désactivé.";

            } elseif (
                !password_verify(
                    $motDePasse,
                    $utilisateur["mot_de_passe"]
                )
            ) {

                $message = "Email ou mot de passe incorrect.";

            } else {

                // =====================================================
                // SÉCURITÉ : NOUVELLE SESSION
                // =====================================================

                session_regenerate_id(true);


                // =====================================================
                // INFORMATIONS DE SESSION
                // =====================================================

                $_SESSION["user_id"] = $utilisateur["id"];
                $_SESSION["user_nom"] = $utilisateur["nom"];
                $_SESSION["user_prenom"] = $utilisateur["prenom"];
                $_SESSION["user_email"] = $utilisateur["email"];
                $_SESSION["role_id"] = $utilisateur["role_id"];
                $_SESSION["role_nom"] = $utilisateur["role_nom"];


                // =====================================================
                // DERNIÈRE CONNEXION
                // =====================================================

                $sqlUpdate = "
                    UPDATE utilisateurs
                    SET dernier_login = NOW()
                    WHERE id = :id
                ";

                $stmtUpdate = $pdo->prepare($sqlUpdate);

                $stmtUpdate->execute([
                    ":id" => $utilisateur["id"]
                ]);


                // =====================================================
                // JOURNALISER LA CONNEXION
                // =====================================================

                $sqlJournal = "
                    INSERT INTO journal_activites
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
                        'connexion',
                        'utilisateurs',
                        'Connexion à l’espace administration',
                        :adresse_ip
                    )
                ";

                $stmtJournal = $pdo->prepare($sqlJournal);

                $stmtJournal->execute([
                    ":utilisateur_id" => $utilisateur["id"],
                    ":adresse_ip" => $_SERVER["REMOTE_ADDR"] ?? null
                ]);


                // =====================================================
                // REDIRECTION VERS LE TABLEAU DE BORD
                // =====================================================

                header("Location: dashboard.php");
                exit;
            }

        } catch (PDOException $e) {

            $message = "Une erreur est survenue lors de la connexion.";

        }
    }
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Connexion - Administration AERL</title>


    <style>

        /* =====================================================
           RESET
        ===================================================== */

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }


        /* =====================================================
           PAGE
        ===================================================== */

        body {

            min-height: 100vh;

            display: flex;

            justify-content: center;

            align-items: center;

            padding: 30px 15px;

            font-family:
                Arial,
                Helvetica,
                sans-serif;

            background:
                linear-gradient(
                    135deg,
                    #0b5ed7 0%,
                    #063b8c 100%
                );
        }


        /* =====================================================
           CONTENEUR
        ===================================================== */

        .login-container {

            width: 100%;

            max-width: 460px;
        }


        /* =====================================================
           CARTE DE CONNEXION
        ===================================================== */

        .login-box {

            width: 100%;

            padding: 42px;

            background: #ffffff;

            border-radius: 18px;

            box-shadow:
                0 20px 50px
                rgba(0, 0, 0, 0.20);
        }


        /* =====================================================
           LOGO / TITRE
        ===================================================== */

        .logo {

            text-align: center;

            margin-bottom: 30px;
        }

        .logo h1 {

            margin-bottom: 8px;

            color: #0b5ed7;

            font-size: 34px;

            font-weight: 800;

            letter-spacing: 1px;
        }

        .logo p {

            color: #777;

            font-size: 14px;

            line-height: 1.5;
        }


        /* =====================================================
           TITRE ADMINISTRATION
        ===================================================== */

        h2 {

            margin-bottom: 30px;

            text-align: center;

            color: #222;

            font-size: 23px;

            font-weight: 700;
        }


        /* =====================================================
           FORMULAIRE
        ===================================================== */

        .login-box form {

            display: flex;

            flex-direction: column;

            gap: 24px;
        }


        /* =====================================================
           GROUPE DE CHAMP
        ===================================================== */

        .form-group {

            width: 100%;
        }


        /* =====================================================
           LABEL
        ===================================================== */

        .form-group label {

            display: block;

            margin-bottom: 9px;

            color: #333;

            font-size: 14px;

            font-weight: 600;
        }


        /* =====================================================
           CHAMPS INPUT
        ===================================================== */

        .form-group input {

            display: block;

            width: 100%;

            height: 52px;

            padding: 0 16px;

            border: 1px solid #d6dbe1;

            border-radius: 10px;

            background: #f8fafc;

            color: #222;

            font-size: 15px;

            outline: none;

            transition:
                border-color 0.25s ease,
                box-shadow 0.25s ease,
                background 0.25s ease;
        }


        /* =====================================================
           PLACEHOLDER
        ===================================================== */

        .form-group input::placeholder {

            color: #9aa1aa;
        }


        /* =====================================================
           INPUT FOCUS
        ===================================================== */

        .form-group input:focus {

            background: #ffffff;

            border-color: #0b5ed7;

            box-shadow:
                0 0 0 4px
                rgba(11, 94, 215, 0.12);
        }


        /* =====================================================
           MESSAGE D'ERREUR
        ===================================================== */

        .message {

            margin-bottom: 22px;

            padding: 13px 15px;

            border-radius: 9px;

            background: #ffe5e5;

            border: 1px solid #f5b5b5;

            color: #b02a37;

            text-align: center;

            font-size: 14px;

            line-height: 1.4;
        }


        /* =====================================================
           BOUTON
        ===================================================== */

        .login-box button {

            width: 100%;

            height: 52px;

            margin-top: 2px;

            border: none;

            border-radius: 10px;

            background: #0b5ed7;

            color: #ffffff;

            font-size: 16px;

            font-weight: 700;

            cursor: pointer;

            transition:
                background 0.25s ease,
                transform 0.25s ease,
                box-shadow 0.25s ease;
        }


        /* =====================================================
           BOUTON HOVER
        ===================================================== */

        .login-box button:hover {

            background: #084298;

            transform: translateY(-2px);

            box-shadow:
                0 6px 15px
                rgba(11, 94, 215, 0.25);
        }


        /* =====================================================
           BOUTON ACTIVE
        ===================================================== */

        .login-box button:active {

            transform: translateY(0);
        }


        /* =====================================================
           FOOTER
        ===================================================== */

        .footer {

            margin-top: 28px;

            text-align: center;

            color: #888;

            font-size: 13px;
        }


        /* =====================================================
           RESPONSIVE
        ===================================================== */

        @media (max-width: 500px) {

            body {

                padding: 20px 12px;
            }

            .login-box {

                padding: 30px 22px;

                border-radius: 14px;
            }

            .logo h1 {

                font-size: 30px;
            }

            h2 {

                font-size: 21px;

                margin-bottom: 25px;
            }

            .login-box form {

                gap: 21px;
            }
        }

    </style>

</head>


<body>

    <div class="login-container">

        <div class="login-box">


            <!-- =================================================
                 LOGO
            ================================================== -->

            <div class="logo">

                <h1>AERL</h1>

                <p>
                    Amicale des Étudiants Ressortissants<br>
                    de Louga à Ziguinchor
                </p>

            </div>


            <!-- =================================================
                 TITRE
            ================================================== -->

            <h2>
                Administration
            </h2>


            <!-- =================================================
                 MESSAGE
            ================================================== -->

            <?php if (!empty($message)): ?>

                <div class="message">

                    <?= htmlspecialchars($message) ?>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 FORMULAIRE
            ================================================== -->

            <form method="POST" action="login.php">


                <!-- EMAIL -->

                <div class="form-group">

                    <label for="email">
                        Adresse e-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Entrez votre adresse e-mail"
                        autocomplete="email"
                        required
                    >

                </div>


                <!-- MOT DE PASSE -->

                <div class="form-group">

                    <label for="mot_de_passe">
                        Mot de passe
                    </label>

                    <input
                        type="password"
                        id="mot_de_passe"
                        name="mot_de_passe"
                        placeholder="Entrez votre mot de passe"
                        autocomplete="current-password"
                        required
                    >

                </div>


                <!-- BOUTON -->

                <button type="submit">
                    Se connecter
                </button>


            </form>


            <!-- =================================================
                 FOOTER
            ================================================== -->

            <div class="footer">

                AERL — Espace d'administration

            </div>


        </div>

    </div>

</body>

</html>