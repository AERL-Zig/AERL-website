<?php

session_start();

require_once __DIR__ . "/config/site.php";


/*
|--------------------------------------------------------------------------
| REDIRECTION SI DÉJÀ CONNECTÉ
|--------------------------------------------------------------------------
*/

if (isset($_SESSION["user_id"])) {

    header("Location: index.php");
    exit;

}


/*
|--------------------------------------------------------------------------
| TRAITEMENT DU FORMULAIRE
|--------------------------------------------------------------------------
*/

$erreur = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $motDePasse = $_POST["mot_de_passe"] ?? "";


    if ($email === "" || $motDePasse === "") {

        $erreur = "Veuillez remplir tous les champs.";

    } else {

        $stmt = $pdo->prepare("
            SELECT
                u.id,
                u.role_id,
                u.nom,
                u.prenom,
                u.email,
                u.mot_de_passe,
                u.actif,
                r.nom AS role_nom
            FROM utilisateurs u
            LEFT JOIN roles r
                ON u.role_id = r.id
            WHERE u.email = ?
            LIMIT 1
        ");

        $stmt->execute([$email]);

        $user = $stmt->fetch();


        if (
            $user &&
            $user["actif"] &&
            password_verify($motDePasse, $user["mot_de_passe"])
        ) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user["id"];
            $_SESSION["role_id"] = $user["role_id"];
            $_SESSION["nom"] = $user["nom"];
            $_SESSION["prenom"] = $user["prenom"];
            $_SESSION["email"] = $user["email"];
            $_SESSION["role_nom"] = $user["role_nom"];


            $stmtLogin = $pdo->prepare("
                UPDATE utilisateurs
                SET dernier_login = NOW()
                WHERE id = ?
            ");

            $stmtLogin->execute([$user["id"]]);


            header("Location: index.php");
            exit;

        } else {

            $erreur = "Email ou mot de passe incorrect.";

        }

    }

}

?>

<?php require_once __DIR__ . "/includes/header.php"; ?>


<section class="section">

    <div class="card login-card">

        <h2 class="section-title">
            🔐 Connexion
        </h2>


        <?php if ($erreur !== ""): ?>

            <div class="alert alert-error">
                <?= e($erreur) ?>
            </div>

        <?php endif; ?>


        <form method="POST" action="login.php">

            <div class="form-group">

                <label for="email">
                    Adresse email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    autocomplete="email"
                >

            </div>


            <div class="form-group">

                <label for="mot_de_passe">
                    Mot de passe
                </label>

                <input
                    type="password"
                    id="mot_de_passe"
                    name="mot_de_passe"
                    required
                    autocomplete="current-password"
                >

            </div>


            <button
                type="submit"
                class="btn"
            >
                Se connecter
            </button>

        </form>

    </div>

</section>


<?php require_once __DIR__ . "/includes/footer.php"; ?>