<?php

require_once __DIR__ . '/config/site.php';
require_once __DIR__ . '/config/auth.php';
require_once __DIR__ . '/config/database.php';

exiger_connexion();

$utilisateur = utilisateur_connecte();

$documents = [];
$categories = [];
$message = '';
$erreur = '';

/*
|--------------------------------------------------------------------------
| Récupération des catégories
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->query("
        SELECT id, nom
        FROM categories_documents
        ORDER BY nom
    ");

    $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $erreur = "Impossible de charger les catégories.";
}

/*
|--------------------------------------------------------------------------
| Ajout d'un document
|--------------------------------------------------------------------------
*/

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $titre = trim($_POST['titre'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $categorie_id = (int) ($_POST['categorie_id'] ?? 0);
    $publie = isset($_POST['publie']) ? 1 : 0;

    if ($titre === '') {
        $erreur = "Le titre du document est obligatoire.";
    } elseif ($categorie_id <= 0) {
        $erreur = "Veuillez sélectionner une catégorie.";
    } elseif (
        !isset($_FILES['fichier']) ||
        $_FILES['fichier']['error'] !== UPLOAD_ERR_OK
    ) {
        $erreur = "Veuillez sélectionner un fichier.";
    } else {

        $fichier = $_FILES['fichier'];

        $extensions_autorisees = [
            'pdf',
            'doc',
            'docx',
            'xls',
            'xlsx',
            'ppt',
            'pptx'
        ];

        $nom_original = $fichier['name'];
        $extension = strtolower(
            pathinfo($nom_original, PATHINFO_EXTENSION)
        );

        if (!in_array($extension, $extensions_autorisees, true)) {

            $erreur = "Format de fichier non autorisé.";

        } elseif ($fichier['size'] > 10 * 1024 * 1024) {

            $erreur = "Le fichier ne doit pas dépasser 10 Mo.";

        } else {

            /*
            |--------------------------------------------------------------------------
            | Dossier d'upload
            |--------------------------------------------------------------------------
            */

            $dossier = __DIR__ . '/uploads/documents/';

            if (!is_dir($dossier)) {
                mkdir($dossier, 0755, true);
            }

            /*
            |--------------------------------------------------------------------------
            | Nom sécurisé et unique
            |--------------------------------------------------------------------------
            */

            $nom_fichier = uniqid('doc_', true) . '.' . $extension;

            $destination = $dossier . $nom_fichier;

            if (!move_uploaded_file($fichier['tmp_name'], $destination)) {

                $erreur = "Impossible d'enregistrer le fichier.";

            } else {

                try {

                    $stmt = $pdo->prepare("
                        INSERT INTO documents (
                            categorie_id,
                            titre,
                            fichier,
                            description,
                            telechargements,
                            publie,
                            created_by
                        )
                        VALUES (
                            :categorie_id,
                            :titre,
                            :fichier,
                            :description,
                            0,
                            :publie,
                            :created_by
                        )
                    ");

                    $stmt->execute([
                        ':categorie_id' => $categorie_id,
                        ':titre' => $titre,
                        ':fichier' => $nom_fichier,
                        ':description' => $description,
                        ':publie' => $publie,
                        ':created_by' => $utilisateur['id']
                    ]);

                    $message = "Document ajouté avec succès.";

                } catch (PDOException $e) {

                    if (file_exists($destination)) {
                        unlink($destination);
                    }

                    $erreur = "Erreur lors de l'enregistrement du document.";
                }
            }
        }
    }
}

/*
|--------------------------------------------------------------------------
| Liste des documents
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->query("
        SELECT
            d.id,
            d.titre,
            d.fichier,
            d.description,
            d.telechargements,
            d.publie,
            d.created_at,
            c.nom AS categorie
        FROM documents d
        INNER JOIN categories_documents c
            ON c.id = d.categorie_id
        ORDER BY d.created_at DESC
    ");

    $documents = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $erreur = "Impossible de charger les documents.";
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Documents - AERL</title>

    <style>

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            color: #222;
        }

        header {
            background: #0f5132;
            color: white;
            padding: 20px 30px;
        }

        header h1 {
            margin: 0 0 5px;
        }

        header a {
            color: white;
            text-decoration: none;
        }

        .container {
            width: min(1150px, 94%);
            margin: 30px auto;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
        }

        .back {
            background: #0f5132;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 8px;
        }

        .panel {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,.08);
            margin-bottom: 25px;
        }

        .panel h2 {
            margin-top: 0;
            color: #0f5132;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        label {
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 11px 13px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        textarea {
            min-height: 100px;
            resize: vertical;
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .checkbox input {
            width: auto;
        }

        button {
            border: none;
            background: #0f5132;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: bold;
        }

        .message {
            padding: 12px 15px;
            background: #d1e7dd;
            color: #0f5132;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .error {
            padding: 12px 15px;
            background: #f8d7da;
            color: #842029;
            border-radius: 7px;
            margin-bottom: 20px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f5f5f5;
        }

        .badge {
            display: inline-block;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-public {
            background: #d1e7dd;
            color: #0f5132;
        }

        .badge-hidden {
            background: #e2e3e5;
            color: #555;
        }

        .download {
            color: #0f5132;
            font-weight: bold;
            text-decoration: none;
        }

        @media (max-width: 700px) {

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .topbar {
                flex-direction: column;
                align-items: flex-start;
            }
        }

    </style>

</head>

<body>

<header>

    <h1>Gestion des documents</h1>

    <a href="dashboard.php">
        ← Retour au tableau de bord
    </a>

</header>

<main class="container">

    <?php if ($message): ?>

        <div class="message">
            <?= e($message) ?>
        </div>

    <?php endif; ?>

    <?php if ($erreur): ?>

        <div class="error">
            <?= e($erreur) ?>
        </div>

    <?php endif; ?>

    <section class="panel">

        <h2>Ajouter un document</h2>

        <form method="POST"
              enctype="multipart/form-data">

            <div class="form-grid">

                <div class="form-group">

                    <label for="titre">
                        Titre
                    </label>

                    <input
                        type="text"
                        id="titre"
                        name="titre"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="categorie_id">
                        Catégorie
                    </label>

                    <select
                        id="categorie_id"
                        name="categorie_id"
                        required
                    >

                        <option value="">
                            -- Sélectionner --
                        </option>

                        <?php foreach ($categories as $categorie): ?>

                            <option value="<?= (int) $categorie['id'] ?>">
                                <?= e($categorie['nom']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group full">

                    <label for="description">
                        Description
                    </label>

                    <textarea
                        id="description"
                        name="description"
                        placeholder="Description du document..."
                    ></textarea>

                </div>

                <div class="form-group full">

                    <label for="fichier">
                        Fichier
                    </label>

                    <input
                        type="file"
                        id="fichier"
                        name="fichier"
                        accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx"
                        required
                    >

                    <small>
                        Formats acceptés : PDF, Word, Excel, PowerPoint.
                        Taille maximale : 10 Mo.
                    </small>

                </div>

                <div class="form-group full checkbox">

                    <input
                        type="checkbox"
                        id="publie"
                        name="publie"
                        checked
                    >

                    <label for="publie">
                        Publier immédiatement
                    </label>

                </div>

                <div class="form-group full">

                    <button type="submit">
                        Ajouter le document
                    </button>

                </div>

            </div>

        </form>

    </section>

    <section class="panel">

        <h2>Documents enregistrés</h2>

        <div class="table-wrapper">

            <table>

                <thead>

                    <tr>
                        <th>Titre</th>
                        <th>Catégorie</th>
                        <th>Statut</th>
                        <th>Téléchargements</th>
                        <th>Date</th>
                        <th>Fichier</th>
                    </tr>

                </thead>

                <tbody>

                <?php if (empty($documents)): ?>

                    <tr>
                        <td colspan="6">
                            Aucun document enregistré.
                        </td>
                    </tr>

                <?php else: ?>

                    <?php foreach ($documents as $document): ?>

                        <tr>

                            <td>
                                <?= e($document['titre']) ?>
                            </td>

                            <td>
                                <?= e($document['categorie']) ?>
                            </td>

                            <td>

                                <?php if ($document['publie']): ?>

                                    <span class="badge badge-public">
                                        Publié
                                    </span>

                                <?php else: ?>

                                    <span class="badge badge-hidden">
                                        Non publié
                                    </span>

                                <?php endif; ?>

                            </td>

                            <td>
                                <?= (int) $document['telechargements'] ?>
                            </td>

                            <td>
                                <?= date(
                                    'd/m/Y',
                                    strtotime($document['created_at'])
                                ) ?>
                            </td>

                            <td>

                                <a
                                    class="download"
                                    href="uploads/documents/<?= rawurlencode($document['fichier']) ?>"
                                    target="_blank"
                                >
                                    Ouvrir
                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                <?php endif; ?>

                </tbody>

            </table>

        </div>

    </section>

</main>

</body>

</html>