<?php
declare(strict_types=1);

if (!defined('PAGE_FILIERES')) {
    header('Location: filieres.php');
    exit;
}

$filiere = ['nom_filiere' => ''];
$erreur = (string) ($_SESSION['form_error'] ?? '');
$valeursFormulaire = $_SESSION['form_values'] ?? [];
$id = (int) ($_GET['edit'] ?? $_SESSION['form_edit_id'] ?? 0);
unset($_SESSION['form_error'], $_SESSION['form_values'], $_SESSION['form_edit_id']);

if ($id > 0) {
    $requete = $pdo->prepare('SELECT * FROM filieres WHERE id_filiere = ?');
    $requete->execute([$id]);
    $trouve = $requete->fetch();
    if (!$trouve) {
        header('Location: filieres.php');
        exit;
    }
    $filiere = array_merge($filiere, $trouve);
}
$filiere = array_merge($filiere, $valeursFormulaire);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_entity'] ?? '') === 'filieres') {
    $filiere['nom_filiere'] = trim((string) ($_POST['nom_filiere'] ?? ''));
    $erreurs = [];
    if (!verifier_csrf()) {
        $erreurs[] = 'Le formulaire a expiré. Veuillez réessayer.';
    }
    if ($filiere['nom_filiere'] === '') {
        $erreurs[] = 'Le nom de la filière est obligatoire.';
    }

    if ($erreurs === []) {
        try {
            if ($id > 0) {
                $requete = $pdo->prepare('UPDATE filieres SET nom_filiere = ? WHERE id_filiere = ?');
                $requete->execute([$filiere['nom_filiere'], $id]);
                $message = 'modifie';
            } else {
                $requete = $pdo->prepare('INSERT INTO filieres (nom_filiere) VALUES (?)');
                $requete->execute([$filiere['nom_filiere']]);
                $message = 'ajoute';
            }
            header('Location: filieres.php?msg=' . $message);
            exit;
        } catch (PDOException $exception) {
            $erreurs[] = (int) ($exception->errorInfo[1] ?? 0) === 1062
                ? 'Cette filière existe déjà.'
                : 'Impossible d’enregistrer cette filière.';
        }
    }

    $_SESSION['form_error'] = implode(' ', array_unique($erreurs));
    $_SESSION['form_values'] = $filiere;
    $_SESSION['form_edit_id'] = $id;
    header('Location: filieres.php?open_form=1');
    exit;
}

$ouvrirFormulaire = $id > 0 || isset($_GET['open_form']) || $erreur !== '';
?>
<dialog class="panel form-dialog" data-form-dialog data-open="<?= $ouvrirFormulaire ? 'true' : 'false' ?>" aria-labelledby="titre-formulaire-filiere">
    <div class="panel-heading"><div><h2 id="titre-formulaire-filiere"><?= $id > 0 ? 'Modifier une filière' : 'Nouvelle filière' ?></h2><p>Renseignez le nom de la filière.</p></div><span class="form-step"><?= $id > 0 ? 'ÉDITION' : 'NOUVEAU' ?></span><button class="dialog-close" type="button" aria-label="Fermer le formulaire">×</button></div>
    <form method="post" action="filieres.php<?= $id > 0 ? '?edit=' . $id : '' ?>" class="data-form">
        <input type="hidden" name="csrf_token" value="<?= h(jeton_csrf()) ?>"><input type="hidden" name="form_entity" value="filieres"><input type="hidden" name="id" value="<?= $id ?>">
        <?php if ($erreur !== ''): ?><p class="notice error" role="alert"><?= h($erreur) ?></p><?php endif; ?>
        <label class="field" for="nom_filiere"><span>Nom de la filière <b>*</b></span><input type="text" id="nom_filiere" name="nom_filiere" maxlength="100" value="<?= h($filiere['nom_filiere']) ?>" required></label>
        <p class="required-note"><b>*</b> Champs obligatoires</p>
        <div class="form-actions"><button class="button button-primary submit-button" type="submit"><?= $id > 0 ? 'Enregistrer les modifications' : 'Ajouter la filière' ?> <span>→</span></button></div>
    </form>
</dialog>