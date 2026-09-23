<?php

session_start();

require_once "../config/database.php";

if (!isset($_SESSION["user_id"])) {

    header("Location: login.php");
    exit;

}

$id = $_GET["id"] ?? null;

if (!$id || !is_numeric($id)) {

    header("Location: membres.php");
    exit;

}


$message = "";
$success = false;


/*
|--------------------------------------------------------------------------
| RÉCUPÉRER LE MEMBRE
|--------------------------------------------------------------------------
*/

$sql = "SELECT *
        FROM membres
        WHERE id = :id
        LIMIT 1";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    ":id" => $id
]);

$membre = $stmt->fetch();


if (!$membre) {

    die("Membre introuvable.");

}


/*
|--------------------------------------------------------------------------
| MODIFICATION
|--------------------------------------------------------------------------
*/

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $matricule = trim($_POST["matricule"] ?? "");
    $nom = trim($_POST["nom"] ?? "");
    $prenom = trim($_POST["prenom"] ?? "");
    $sexe = trim($_POST["sexe"] ?? "");
    $date_naissance = $_POST["date_naissance"] ?? null;
    $telephone = trim($_POST["telephone"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $departement = trim($_POST["departement"] ?? "");
    $niveau = trim($_POST["niveau"] ?? "");
    $annee_universitaire = trim($_POST["annee_universitaire"] ?? "");
    $statut = trim($_POST["statut"] ?? "actif");


    if ($matricule === "" || $nom === "" || $prenom === "") {

        $message = "Veuillez remplir les champs obligatoires.";

    } else {

        try {

            $sql = "UPDATE membres
                    SET
                        matricule = :matricule,
                        nom = :nom,
                        prenom = :prenom,
                        sexe = :sexe,
                        date_naissance = :date_naissance,
                        telephone = :telephone,
                        email = :email,
                        departement = :departement,
                        niveau = :niveau,
                        annee_universitaire = :annee_universitaire,
                        statut = :statut
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([

                ":matricule" => $matricule,
                ":nom" => $nom,
                ":prenom" => $prenom,
                ":sexe" => $sexe ?: null,
                ":date_naissance" => $date_naissance ?: null,
                ":telephone" => $telephone ?: null,
                ":email" => $email ?: null,
                ":departement" => $departement ?: null,
                ":niveau" => $niveau ?: null,
                ":annee_universitaire" => $annee_universitaire ?: null,
                ":statut" => $statut,
                ":id" => $id

            ]);


            $success = true;

            $message = "Membre modifié avec succès.";


            // Recharger les données
            $stmt = $pdo->prepare(
                "SELECT * FROM membres WHERE id = :id"
            );

            $stmt->execute([
                ":id" => $id
            ]);

            $membre = $stmt->fetch();


        } catch (PDOException $e) {

            if ($e->getCode() === "23000") {

                $message = "Ce matricule existe déjà.";

            } else {

                $message = "Erreur lors de la modification.";

            }

        }

    }

}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Modifier un membre - AERL</title>

<style>

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Arial, Helvetica, sans-serif;
    background: #f5f7fb;
}

.container {
    max-width: 850px;
    margin: 40px auto;
    padding: 20px;
}

.box {
    background: white;
    padding: 35px;
    border-radius: 14px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
}

h1 {
    margin-bottom: 25px;
}

.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

label {
    margin-bottom: 7px;
    font-weight: bold;
}

input,
select {
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    font-size: 15px;
}

.actions {
    margin-top: 30px;
    display: flex;
    gap: 10px;
}

button,
.btn {
    padding: 12px 20px;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    cursor: pointer;
}

button {
    background: #0b5ed7;
    color: white;
}

.btn {
    background: #6c757d;
    color: white;
}

.message {
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 20px;
    background: #fff3cd;
    color: #664d03;
}

.success {
    background: #d1e7dd;
    color: #0f5132;
}

@media (max-width: 700px) {

    .form-grid {
        grid-template-columns: 1fr;
    }

}

</style>

</head>

<body>

<div class="container">

<div class="box">

<h1>Modifier le membre</h1>


<?php if ($message !== "") : ?>

<div class="message <?= $success ? "success" : "" ?>">

<?= htmlspecialchars($message) ?>

</div>

<?php endif; ?>


<form method="POST">


<div class="form-grid">


<div class="form-group">

<label>Matricule *</label>

<input
    type="text"
    name="matricule"
    value="<?= htmlspecialchars($membre["matricule"] ?? "") ?>"
    required
>

</div>


<div class="form-group">

<label>Nom *</label>

<input
    type="text"
    name="nom"
    value="<?= htmlspecialchars($membre["nom"] ?? "") ?>"
    required
>

</div>


<div class="form-group">

<label>Prénom *</label>

<input
    type="text"
    name="prenom"
    value="<?= htmlspecialchars($membre["prenom"] ?? "") ?>"
    required
>

</div>


<div class="form-group">

<label>Sexe</label>

<select name="sexe">

<option value="">
Sélectionner
</option>

<option
    value="F"
    <?= ($membre["sexe"] ?? "") === "F" ? "selected" : "" ?>
>
Féminin
</option>

<option
    value="M"
    <?= ($membre["sexe"] ?? "") === "M" ? "selected" : "" ?>
>
Masculin
</option>

</select>

</div>


<div class="form-group">

<label>Date de naissance</label>

<input
    type="date"
    name="date_naissance"
    value="<?= htmlspecialchars($membre["date_naissance"] ?? "") ?>"
>

</div>


<div class="form-group">

<label>Téléphone</label>

<input
    type="text"
    name="telephone"
    value="<?= htmlspecialchars($membre["telephone"] ?? "") ?>"
>

</div>


<div class="form-group">

<label>Email</label>

<input
    type="email"
    name="email"
    value="<?= htmlspecialchars($membre["email"] ?? "") ?>"
>

</div>


<div class="form-group">

<label>Département</label>

<input
    type="text"
    name="departement"
    value="<?= htmlspecialchars($membre["departement"] ?? "") ?>"
>

</div>


<div class="form-group">

<label>Niveau</label>

<input
    type="text"
    name="niveau"
    value="<?= htmlspecialchars($membre["niveau"] ?? "") ?>"
>

</div>


<div class="form-group">

<label>Année universitaire</label>

<input
    type="text"
    name="annee_universitaire"
    value="<?= htmlspecialchars($membre["annee_universitaire"] ?? "") ?>"
>

</div>


<div class="form-group">

<label>Statut</label>

<select name="statut">

<option
    value="actif"
    <?= ($membre["statut"] ?? "") === "actif" ? "selected" : "" ?>
>
Actif
</option>

<option
    value="inactif"
    <?= ($membre["statut"] ?? "") === "inactif" ? "selected" : "" ?>
>
Inactif
</option>

</select>

</div>


</div>


<div class="actions">

<button type="submit">
Enregistrer les modifications
</button>

<a href="membres.php" class="btn">
Retour
</a>

</div>


</form>

</div>

</div>

</body>

</html>