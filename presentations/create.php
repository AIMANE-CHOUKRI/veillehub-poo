<?php 
require __DIR__ . "/../config/database.php";
include __DIR__ . "/../includes/functions.php";
$pdo = (new Database())->connecter();

$erreurs = [];
$apprenant_id = '';
$sujet_id = '';
$date_presentation = '';

$rqtCreate = $pdo->prepare('INSERT INTO presentations (apprenant_id, sujet_id, date_presentation)
        VALUES (?,?,?)');

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $apprenant_id = (int) $_POST['apprenant_id'];
    $sujet_id = (int) $_POST['sujet_id'];
    $date_presentation = $_POST['date_presentation'];

    if($apprenant_id <= 0){
        $erreurs[] = "L'apprenant est obligatoire.";
    }
    if($sujet_id <= 0){
        $erreurs[] = 'Merci de choisir un sujet.';
    }
    if($date_presentation){
        $erreurs[] = 'Merci de choisir une date pour la présentation.';
    }

    if(count($erreurs) === 0){
        $rqtCreate->execute([$apprenant_id,$sujet_id,$date_presentation]);
        // $pdo->exec("INSERT INTO sujets (titre, categorie, difficulte,description, formateur_id)
        //  VALUES ('$titre','$categorie','$difficulte','$description','$formateur_id')");
        header('Location: index.php?message=ajout');
        exit;
    }
}
// $requeteFormateurs = $pdo->prepare('SELECT id, prenom, nom FROM formateurs ORDER BY nom');

$apprenants = $pdo->query('SELECT id, prenom, nom FROM apprenants ORDER BY nom')->fetchAll();
$sujets = $pdo->query('SELECT id, titre FROM sujets ORDER BY titre')->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planifier une présentation · VeilleHub</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<!-- Barre de navigation -->
<header class="topbar">
    <div class="topbar-inner">
        <a class="brand" href="../index.php">Veille<span>Hub</span></a>
        <nav class="nav">
            <a href="../index.php">Statistiques</a>
            <a href="../sujets/index.php">Sujets</a>
            <a href="../apprenants/index.php">Apprenants</a>
            <a href="../presentations/index.php">Présentations</a>
        </nav>
    </div>
</header>
<main class="container">
<!-- Titre de la page -->
<div class="page-head">
    <div>
        <h1>Planifier une présentation</h1>
        <p class="subtitle">Choisir un apprenant, un sujet et une date.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <?php foreach($erreurs as $erreur): ?>
            <?= $erreur; ?><br>
        <?php endforeach; ?>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <div class="form-row">
            <div>
                <label for="apprenant_id">Apprenant</label>
                <select id="apprenant_id" name="apprenant_id">
                    <option value="">— Choisir un apprenant —</option>
                    <?php foreach($apprenants as $apprenant): ?>
                        <option value="<?= $apprenant['id'] ?>"><?= $apprenant['prenom'] ?> <?= $apprenant['nom'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="sujet_id">Sujet</label>
                <select id="sujet_id" name="sujet_id">
                    <option value="">— Choisir un sujet —</option>
                    <?php foreach($sujets as $sujet): ?>
                        <option value="<?= $sujet['id'] ?>"><?= $sujet['titre'] ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div>
            <label for="date_presentation">Date de la présentation</label>
            <input type="date" id="date_presentation" name="date_presentation" value="">
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Planifier</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
