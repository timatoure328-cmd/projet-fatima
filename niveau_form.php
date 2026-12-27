<?php
declare(strict_types=1);

if (!defined('PAGE_NIVEAUX')) {
    header('Location: niveaux.php');
    exit;
}

$niveau = ['libelle' => ''];
$erreur = (string) ($_SESSION['form_error'] ?? '');
$valeursFormulaire = $_SESSION['form_values'] ?? [];
$id = (int) ($_GET['edit'] ?? $_SESSION['form_edit_id'] ?? 0);
unset($_SESSION['form_error'], $_SESSION['form_values'], $_SESSION['form_edit_id']);

if ($id > 0) {
    $requete = $pdo->prepare('SELECT * FROM niveaux WHERE id_niveau = ?');
    $requete->execute([$id]);
    $trouve = $requete->fetch();
    if (!$trouve) {
        header('Location: niveaux.php');
        exit;
    }
    $niveau = array_merge($niveau, $trouve);
}
$niveau = array_merge($niveau, $valeursFormulaire);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_entity'] ?? '') === 'niveaux') {
    $niveau['libelle'] = trim((string) ($_POST['libelle'] ?? ''));
    $erreurs = [];
    if (!verifier_csrf()) {
        $erreurs[] = 'Le formulaire a expiré. Veuillez réessayer.';
    }
    if ($niveau['libelle'] === '') {
        $erreurs[] = 'Le libellé du niveau est obligatoire.';
    } elseif (strlen($niveau['libelle']) > 10) {
        $erreurs[] = 'Le libellé du niveau ne peut pas dépasser 10 caractères.';
    }

    if ($erreurs === []) {
        try {
            if ($id > 0) {
                $requete = $pdo->prepare('UPDATE niveaux SET libelle = ? WHERE id_niveau = ?');
                $requete->execute([$niveau['libelle'], $id]);
                $message = 'modifie';
            } else {
                $requete = $pdo->prepare('INSERT INTO niveaux (libelle) VALUES (?)');
                $requete->execute([$niveau['libelle']]);
                $message = 'ajoute';
            }
            header('Location: niveaux.php?msg=' . $message);
            exit;
        } catch (PDOException $exception) {
            $erreurs[] = (int) ($exception->errorInfo[1] ?? 0) === 1062
                ? 'Ce niveau existe déjà.'
                : 'Impossible d’enregistrer ce niveau.';
        }
    }

    $_SESSION['form_error'] = implode(' ', array_unique($erreurs));
    $_SESSION['form_values'] = $niveau;
    $_SESSION['form_edit_id'] = $id;
    header('Location: niveaux.php?open_form=1');
    exit;
}

$ouvrirFormulaire = $id > 0 || isset($_GET['open_form']) || $erreur !== '';
?>
<dialog class="panel form-dialog" data-form-dialog data-open="<?= $ouvrirFormulaire ? 'true' : 'false' ?>" aria-labelledby="titre-formulaire-niveau">
    <div class="panel-heading"><div><h2 id="titre-formulaire-niveau"><?= $id > 0 ? 'Modifier un niveau' : 'Nouveau niveau' ?></h2><p>Choisissez le niveau d’études.</p></div><span class="form-step"><?= $id > 0 ? 'ÉDITION' : 'NOUVEAU' ?></span><button class="dialog-close" type="button" aria-label="Fermer le formulaire">×</button></div>
    <form method="post" action="niveaux.php<?= $id > 0 ? '?edit=' . $id : '' ?>" class="data-form">
        <input type="hidden" name="csrf_token" value="<?= h(jeton_csrf()) ?>"><input type="hidden" name="form_entity" value="niveaux"><input type="hidden" name="id" value="<?= $id ?>">
        <?php if ($erreur !== ''): ?><p class="notice error" role="alert"><?= h($erreur) ?></p><?php endif; ?>
        <label class="field" for="libelle"><span>Niveau (exemple : L1) <b>*</b></span><input type="text" id="libelle" name="libelle" maxlength="10" value="<?= h($niveau['libelle']) ?>" required></label>
        <p class="required-note"><b>*</b> Champs obligatoires</p>
        <div class="form-actions"><button class="button button-primary submit-button" type="submit"><?= $id > 0 ? 'Enregistrer les modifications' : 'Ajouter le niveau' ?> <span>→</span></button></div>
    </form>
</dialog>