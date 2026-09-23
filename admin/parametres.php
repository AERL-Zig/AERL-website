<?php

session_start();

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

require_once "../config/database.php";


/* =========================================================
   RÉCUPÉRATION DES PARAMÈTRES
   ========================================================= */

$stmt = $pdo->query("
    SELECT
        id,
        nom_amicale,
        slogan,
        logo,
        banniere,
        email,
        telephone,
        adresse,
        facebook,
        instagram,
        linkedin,
        youtube,
        whatsapp,
        couleur_principale,
        couleur_secondaire,
        created_at,
        updated_at
    FROM parametres
    ORDER BY id ASC
    LIMIT 1
");

$parametres = $stmt->fetch();


/* =========================================================
   SI AUCUN PARAMÈTRE
   ========================================================= */

if (!$parametres) {

    $stmtInsert = $pdo->prepare("
        INSERT INTO parametres
        (
            nom_amicale,
            slogan,
            couleur_principale,
            couleur_secondaire
        )
        VALUES (?, ?, ?, ?)
    ");

    $stmtInsert->execute([
        "Amicale des Étudiants Ressortissants de Louga à Ziguinchor",
        "Unis par nos origines, engagés pour notre avenir.",
        "#1e3a8a",
        "#3b82f6"
    ]);


    header("Location: parametres.php");
    exit;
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

    <title>Paramètres du site - AERL</title>


    <style>

        * {
            box-sizing: border-box;
        }


        body {
            margin: 0;

            font-family: Arial, Helvetica, sans-serif;

            background: #f4f7fb;

            color: #1f2937;
        }


        .container {
            width: 92%;

            max-width: 1100px;

            margin: 40px auto;
        }


        /* =====================================================
           EN-TÊTE
           ===================================================== */

        .top {
            display: flex;

            justify-content: space-between;

            align-items: center;

            gap: 20px;

            margin-bottom: 25px;
        }


        .top h1 {
            margin: 0;

            color: #1e3a8a;

            font-size: 28px;
        }


        .top p {
            margin: 7px 0 0;

            color: #64748b;
        }


        .actions {
            display: flex;

            gap: 10px;

            flex-wrap: wrap;
        }


        /* =====================================================
           BOUTONS
           ===================================================== */

        .btn {
            display: inline-block;

            text-decoration: none;

            border: none;

            cursor: pointer;

            padding: 10px 15px;

            border-radius: 7px;

            font-size: 13px;

            font-weight: bold;
        }


        .btn-modifier {
            background: #1e3a8a;

            color: white;
        }


        .btn-modifier:hover {
            background: #2563eb;
        }


        .btn-retour {
            background: #e5e7eb;

            color: #1f2937;
        }


        .btn-retour:hover {
            background: #d1d5db;
        }


        /* =====================================================
           GRILLE
           ===================================================== */

        .grid {
            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 22px;
        }


        .card {
            background: white;

            border-radius: 15px;

            padding: 25px;

            border: 1px solid #e5e7eb;

            box-shadow:
                0 8px 25px rgba(15, 23, 42, 0.07);
        }


        .card-full {
            grid-column: 1 / -1;
        }


        .card h2 {
            margin-top: 0;

            margin-bottom: 20px;

            color: #1e3a8a;

            font-size: 19px;
        }


        /* =====================================================
           INFORMATIONS
           ===================================================== */

        .info-row {
            display: flex;

            justify-content: space-between;

            gap: 20px;

            padding: 12px 0;

            border-bottom: 1px solid #e5e7eb;
        }


        .info-row:last-child {
            border-bottom: none;
        }


        .label {
            font-weight: bold;

            color: #475569;

            min-width: 180px;
        }


        .value {
            color: #1f2937;

            text-align: right;

            word-break: break-word;
        }


        .empty-value {
            color: #94a3b8;

            font-style: italic;
        }


        /* =====================================================
           COULEURS
           ===================================================== */

        .color-preview {
            display: inline-flex;

            align-items: center;

            gap: 10px;
        }


        .color-box {
            width: 28px;

            height: 28px;

            border-radius: 6px;

            border: 1px solid #cbd5e1;
        }


        /* =====================================================
           LOGO
           ===================================================== */

        .logo-preview {
            max-width: 160px;

            max-height: 100px;

            object-fit: contain;

            border-radius: 8px;

            border: 1px solid #e5e7eb;

            padding: 5px;

            background: #f8fafc;
        }


        .no-image {
            color: #94a3b8;

            font-style: italic;
        }


        /* =====================================================
           RESPONSIVE
           ===================================================== */

        @media (max-width: 800px) {

            .grid {
                grid-template-columns: 1fr;
            }


            .card-full {
                grid-column: auto;
            }


            .top {
                flex-direction: column;

                align-items: flex-start;
            }

        }


        @media (max-width: 600px) {

            .info-row {
                flex-direction: column;

                gap: 5px;
            }


            .value {
                text-align: left;
            }

        }

    </style>

</head>


<body>


<div class="container">


    <!-- =====================================================
         EN-TÊTE
         ===================================================== -->

    <div class="top">

        <div>

            <h1>
                Paramètres du site
            </h1>

            <p>
                Gérez les informations générales de l'AERL.
            </p>

        </div>


        <div class="actions">

            <a
                href="dashboard.php"
                class="btn btn-retour"
            >
                ← Retour
            </a>


            <a
                href="modifier_parametres.php?id=<?= (int) $parametres["id"] ?>"
                class="btn btn-modifier"
            >
                ✏ Modifier les paramètres
            </a>

        </div>

    </div>


    <div class="grid">


        <!-- =================================================
             IDENTITÉ
             ================================================= -->

        <div class="card">

            <h2>
                🏢 Identité de l'AERL
            </h2>


            <div class="info-row">

                <span class="label">
                    Nom de l'amicale
                </span>

                <span class="value">
                    <?= htmlspecialchars(
                        $parametres["nom_amicale"]
                    ) ?>
                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Slogan
                </span>

                <span class="value">

                    <?php if (!empty($parametres["slogan"])): ?>

                        <?= htmlspecialchars(
                            $parametres["slogan"]
                        ) ?>

                    <?php else: ?>

                        <span class="empty-value">
                            Non renseigné
                        </span>

                    <?php endif; ?>

                </span>

            </div>

        </div>


        <!-- =================================================
             CONTACT
             ================================================= -->

        <div class="card">

            <h2>
                📞 Coordonnées
            </h2>


            <div class="info-row">

                <span class="label">
                    Email
                </span>

                <span class="value">

                    <?php if (!empty($parametres["email"])): ?>

                        <?= htmlspecialchars(
                            $parametres["email"]
                        ) ?>

                    <?php else: ?>

                        <span class="empty-value">
                            Non renseigné
                        </span>

                    <?php endif; ?>

                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Téléphone
                </span>

                <span class="value">

                    <?php if (!empty($parametres["telephone"])): ?>

                        <?= htmlspecialchars(
                            $parametres["telephone"]
                        ) ?>

                    <?php else: ?>

                        <span class="empty-value">
                            Non renseigné
                        </span>

                    <?php endif; ?>

                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Adresse
                </span>

                <span class="value">

                    <?php if (!empty($parametres["adresse"])): ?>

                        <?= nl2br(
                            htmlspecialchars(
                                $parametres["adresse"]
                            )
                        ) ?>

                    <?php else: ?>

                        <span class="empty-value">
                            Non renseignée
                        </span>

                    <?php endif; ?>

                </span>

            </div>

        </div>


        <!-- =================================================
             RÉSEAUX SOCIAUX
             ================================================= -->

        <div class="card">

            <h2>
                🌐 Réseaux sociaux
            </h2>


            <?php

            $reseaux = [
                "facebook" => "Facebook",
                "instagram" => "Instagram",
                "linkedin" => "LinkedIn",
                "youtube" => "YouTube",
                "whatsapp" => "WhatsApp"
            ];

            ?>


            <?php foreach ($reseaux as $champ => $nom): ?>

                <div class="info-row">

                    <span class="label">
                        <?= $nom ?>
                    </span>

                    <span class="value">

                        <?php if (!empty($parametres[$champ])): ?>

                            <?= htmlspecialchars(
                                $parametres[$champ]
                            ) ?>

                        <?php else: ?>

                            <span class="empty-value">
                                Non renseigné
                            </span>

                        <?php endif; ?>

                    </span>

                </div>

            <?php endforeach; ?>

        </div>


        <!-- =================================================
             APPARENCE
             ================================================= -->

        <div class="card">

            <h2>
                🎨 Apparence
            </h2>


            <div class="info-row">

                <span class="label">
                    Couleur principale
                </span>

                <span class="value">

                    <span class="color-preview">

                        <span
                            class="color-box"
                            style="background: <?= htmlspecialchars(
                                $parametres["couleur_principale"]
                            ) ?>;"
                        ></span>

                        <?= htmlspecialchars(
                            $parametres["couleur_principale"]
                        ) ?>

                    </span>

                </span>

            </div>


            <div class="info-row">

                <span class="label">
                    Couleur secondaire
                </span>

                <span class="value">

                    <span class="color-preview">

                        <span
                            class="color-box"
                            style="background: <?= htmlspecialchars(
                                $parametres["couleur_secondaire"]
                            ) ?>;"
                        ></span>

                        <?= htmlspecialchars(
                            $parametres["couleur_secondaire"]
                        ) ?>

                    </span>

                </span>

            </div>

        </div>


        <!-- =================================================
             LOGO
             ================================================= -->

        <div class="card">

            <h2>
                🖼️ Logo
            </h2>


            <?php if (!empty($parametres["logo"])): ?>

                <img
                    src="../<?= htmlspecialchars(
                        $parametres["logo"]
                    ) ?>"
                    alt="Logo AERL"
                    class="logo-preview"
                >

            <?php else: ?>

                <p class="no-image">
                    Aucun logo enregistré.
                </p>

            <?php endif; ?>

        </div>


        <!-- =================================================
             BANNIÈRE
             ================================================= -->

        <div class="card">

            <h2>
                🖼️ Bannière
            </h2>


            <?php if (!empty($parametres["banniere"])): ?>

                <img
                    src="../<?= htmlspecialchars(
                        $parametres["banniere"]
                    ) ?>"
                    alt="Bannière AERL"
                    style="
                        width:100%;
                        max-height:160px;
                        object-fit:cover;
                        border-radius:10px;
                    "
                >

            <?php else: ?>

                <p class="no-image">
                    Aucune bannière enregistrée.
                </p>

            <?php endif; ?>

        </div>


    </div>


</div>


</body>

</html>