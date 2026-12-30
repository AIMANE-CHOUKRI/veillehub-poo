<?php 

require __DIR__ . '/../config/database.php';
$pdo = (new Database())->connecter();

require __DIR__ . "/../src/Entity/User.php";
require __DIR__ . "/../src/Entity/Formateur.php";
require __DIR__ . "/../src/Entity/Apprenant.php";

$requeteDelete = $pdo->prepare('DELETE FROM sujets WHERE id = ?');

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int) $_POST['id'];
    $requeteDelete->execute([$id]);
}
header('Location: index.php?message=suppression');
exit;
?>