<?php
declare(strict_types=1);

require_once __DIR__ . '/connexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifier_csrf()) {
    header('Location: filieres.php');
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
if ($id > 0) {
    try {
        $requete = $pdo->prepare('DELETE FROM filieres WHERE id_filiere = ?');
        $requete->execute([$id]);
        header('Location: filieres.php?msg=supprime');
    } catch (PDOException $exception) {
        // La clé étrangère du professeur interdit de supprimer une filière encore utilisée.
        if ((int) ($exception->errorInfo[1] ?? 0) === 1451) {
            header('Location: filieres.php?msg=lie');
        } else {
            throw $exception;
        }
    }
}
exit;