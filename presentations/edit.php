<?php 
require __DIR__ ."/../config/database.php";
include __DIR__ . "/../includes/functions.php";
$pdo = (new Database())->connecter();

$erreurs = [];
$id = $_GET['id'];

$rqtSujet = $pdo->prepare("SELECT * FROM sujets WHERE id = ?");

$rqtEdit = $pdo->prepare("UPDATE presentations SET apprenant_id = ?, sujet_id = ?, date_presentation = ? WHERE id = ?");

if ($_SERVER["REQUEST_METHOD"] === "POST"){
    $titre = $_POST['titre'];
    $categorie =  $_POST["categorie"];
    $difficulte =  $_POST["difficulte"];
    $description =  $_POST["description"];
    $formateur_id = (int) $_POST["formateur_id"];
    if($titre === ''){
        $erreurs[] = 'Le titre est obligatoire.';
    }
    if($categorie ===''){
        $erreurs[] = 'La categorie est obligatoire.';
    }
    if($description === ''){
        $erreurs[] = 'la difficulte est obligatoire.';
    }
    if($formateur_id === 0) {
         $erreurs[] = 'les formateurs sont obligatoires.';
    }
    if(count($erreurs) === 0){
        // $pdo->query("UPDATE sujets SET titre ='$titre', categorie ='$categorie', difficulte = '$difficulte', description ='$description', formateur_id='$formateur_id' WHERE id = $id");
        $requeteEdit->execute([$titre,$categorie,$difficulte,$description,$formateur_id,$id]);
        header("location: index.php");
        exit;
    } 
} 

// $sujet=$pdo->query("SELECT * FROM sujets WHERE id = $id")->fetch();
$requeteSujet->execute([$id]);
$sujet = $requeteSujet->fetch();
$formateur=$pdo->query("SELECT id,nom,prenom FROM formateurs ORDER BY id")->fetchAll();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Noter une présentation · VeilleHub</title>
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
        <h1>Noter une présentation</h1>
        <p class="subtitle">Saisir la note sur 20 et un feedback pour l'apprenant.</p>
    </div>
    <a class="btn btn-light" href="../presentations/index.php">← Retour à la liste</a>
</div>

<!-- Message d'erreur -->
<div class="alert alert-error">
    Merci de corriger les erreurs suivantes :
    <ul>
        <li>La note doit être un nombre entre 0 et 20.</li>
    </ul>
</div>

<!-- Formulaire -->
<section class="card">
    <form class="form" method="post" action="" novalidate>
        <input type="hidden" name="id" value="2">

        <div class="form-row">
            <div>
                <label>Apprenant</label>
                <div class="readonly">Yassine Amrani</div>
            </div>
            <div>
                <label>Sujet</label>
                <div class="readonly">Les jointures SQL</div>
            </div>
        </div>

        <div>
            <label>Date</label>
            <div class="readonly">22/12/2026</div>
        </div>

        <div>
            <label for="note">Note <span class="hint">(sur 20)</span></label>
            <input type="number" id="note" name="note" value="" min="0" max="20" step="0.5" placeholder="Ex. 15.5">
        </div>

        <div>
            <label for="feedback">Feedback</label>
            <textarea id="feedback" name="feedback" placeholder="Points forts, points à améliorer…"></textarea>
        </div>

        <div class="form-actions">
            <button class="btn" type="submit">Enregistrer la note</button>
            <a class="btn btn-light" href="../presentations/index.php">Annuler</a>
        </div>
    </form>
</section>

</main>
<!-- Pied de page -->
<footer class="footer">VeilleHub · gestion des veilles de la classe</footer>
</body>
</html>
