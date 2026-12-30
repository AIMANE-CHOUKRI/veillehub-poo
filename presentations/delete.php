<?php 

require __DIR__ . '/../config/database.php';
$pdo = (new Database())->connecter();

$requeteDelete = $pdo->prepare('DELETE FROM presentations WHERE id = ?');

if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $id = (int) $_POST['id'];
    $rqtDelete->execute([$id]);
}
header('Location: index.php?message=suppression');
exit;
?>