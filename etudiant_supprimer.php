<?php
declare(strict_types=1);

require_once __DIR__ . '/connexion.php';

// Une suppression doit toujours venir d'un formulaire POST avec un jeton de session valide.
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifier_csrf()) {
    header('Location: etudiants.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    $requete = $pdo->prepare('DELETE FROM etudiants WHERE id_etudiant = ?');
    $requete->execute([$id]);
}

header('Location: etudiants.php?msg=supprime');
exit;