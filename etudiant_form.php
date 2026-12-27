<?php
declare(strict_types=1);

// Ce formulaire est inclus uniquement depuis etudiants.php pour rester dans sa fenêtre modale.
if (!defined('PAGE_ETUDIANTS')) {
    header('Location: etudiants.php');
    exit;
}

$etudiant = [
    'matricule' => '', 'nom' => '', 'prenom' => '', 'date_naissance' => '',
    'email' => '', 'id_filiere' => 0, 'id_niveau' => 0,
];
$erreur = (string) ($_SESSION['form_error'] ?? '');
$valeursFormulaire = $_SESSION['form_values'] ?? [];
$id = (int) ($_GET['edit'] ?? $_SESSION['form_edit_id'] ?? 0);
unset($_SESSION['form_error'], $_SESSION['form_values'], $_SESSION['form_edit_id']);

// En mode modification, charge l'étudiant pour préremplir les champs.
if ($id > 0) {
    $requete = $pdo->prepare('SELECT * FROM etudiants WHERE id_etudiant = ?');
    $requete->execute([$id]);
    $trouve = $requete->fetch();
    if (!$trouve) {
        header('Location: etudiants.php');
        exit;
    }
    $etudiant = array_merge($etudiant, $trouve);
}
$etudiant = array_merge($etudiant, $valeursFormulaire);
$filieres = $pdo->query('SELECT id_filiere, nom_filiere FROM filieres ORDER BY nom_filiere')->fetchAll();
$niveaux = $pdo->query('SELECT id_niveau, libelle FROM niveaux ORDER BY libelle')->fetchAll();

// Le formulaire renvoie le POST à la liste, qui inclut ce fichier avant d'afficher la page.
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_entity'] ?? '') === 'etudiants') {
    $erreurs = [];
    if (!verifier_csrf()) {
        $erreurs[] = 'Le formulaire a expiré. Veuillez réessayer.';
    }
    foreach (['matricule', 'nom', 'prenom', 'date_naissance', 'email'] as $champ) {
        $etudiant[$champ] = trim((string) ($_POST[$champ] ?? ''));
        if ($etudiant[$champ] === '') {
            $erreurs[] = 'Tous les champs sont obligatoires.';
        }
    }
    $etudiant['id_filiere'] = (int) ($_POST['id_filiere'] ?? 0);
    $etudiant['id_niveau'] = (int) ($_POST['id_niveau'] ?? 0);

    $date = $etudiant['date_naissance'] === '' ? false : DateTime::createFromFormat('!Y-m-d', $etudiant['date_naissance']);
    if ($etudiant['date_naissance'] !== '' && (!$date || $date->format('Y-m-d') !== $etudiant['date_naissance'])) {
        $erreurs[] = 'La date de naissance est invalide.';
    }
    if ($etudiant['email'] !== '' && !filter_var($etudiant['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = 'L’adresse e-mail est invalide.';
    }

    // Vérifie que les identifiants des listes déroulantes existent réellement dans la base.
    foreach (['id_filiere' => 'filieres', 'id_niveau' => 'niveaux'] as $champ => $table) {
        $verification = $pdo->prepare("SELECT COUNT(*) FROM {$table} WHERE " . ($table === 'filieres' ? 'id_filiere' : 'id_niveau') . ' = ?');
        $verification->execute([$etudiant[$champ]]);
        if (!$verification->fetchColumn()) {
            $erreurs[] = 'Veuillez choisir une filière et un niveau existants.';
            break;
        }
    }

    if ($erreurs === []) {
        try {
            if ($id > 0) {
                $requete = $pdo->prepare(
                    'UPDATE etudiants SET matricule = ?, nom = ?, prenom = ?, date_naissance = ?, email = ?, id_filiere = ?, id_niveau = ? WHERE id_etudiant = ?'
                );
                $requete->execute([$etudiant['matricule'], $etudiant['nom'], $etudiant['prenom'], $etudiant['date_naissance'], $etudiant['email'], $etudiant['id_filiere'], $etudiant['id_niveau'], $id]);
                $message = 'modifie';
            } else {
                $requete = $pdo->prepare(
                    'INSERT INTO etudiants (matricule, nom, prenom, date_naissance, email, id_filiere, id_niveau) VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $requete->execute([$etudiant['matricule'], $etudiant['nom'], $etudiant['prenom'], $etudiant['date_naissance'], $etudiant['email'], $etudiant['id_filiere'], $etudiant['id_niveau']]);
                $message = 'ajoute';
            }
            header('Location: etudiants.php?msg=' . $message);
            exit;
        } catch (PDOException $exception) {
            $erreurs[] = (int) ($exception->errorInfo[1] ?? 0) === 1062
                ? 'Ce matricule existe déjà.'
                : 'Impossible d’enregistrer cet étudiant. Vérifiez les valeurs sélectionnées.';
        }
    }

    // Mémorise la saisie et rouvre la modale après la redirection.
    $_SESSION['form_error'] = implode(' ', array_unique($erreurs));
    $_SESSION['form_values'] = $etudiant;
    $_SESSION['form_edit_id'] = $id;
    header('Location: etudiants.php?open_form=1');
    exit;
}

$ouvrirFormulaire = $id > 0 || isset($_GET['open_form']) || $erreur !== '';
?>
<dialog class="panel form-dialog" data-form-dialog data-open="<?= $ouvrirFormulaire ? 'true' : 'false' ?>" aria-labelledby="titre-formulaire-etudiant">
    <div class="panel-heading">
        <div><h2 id="titre-formulaire-etudiant"><?= $id > 0 ? 'Modifier un étudiant' : 'Nouvel étudiant' ?></h2><p>Renseignez les informations de l’étudiant.</p></div>
        <span class="form-step"><?= $id > 0 ? 'ÉDITION' : 'NOUVEAU' ?></span>
        <button class="dialog-close" type="button" aria-label="Fermer le formulaire">×</button>
    </div>
    <form method="post" action="etudiants.php<?= $id > 0 ? '?edit=' . $id : '' ?>" class="data-form">
        <input type="hidden" name="csrf_token" value="<?= h(jeton_csrf()) ?>">
        <input type="hidden" name="form_entity" value="etudiants">
        <input type="hidden" name="id" value="<?= $id ?>">
        <?php if ($erreur !== ''): ?><p class="notice error" role="alert"><?= h($erreur) ?></p><?php endif; ?>
        <?php if ($filieres === []): ?><p class="notice error">Aucune filière n’existe. Ajoutez-en une avant de créer un étudiant.</p><?php endif; ?>
        <label class="field" for="matricule"><span>Matricule <b>*</b></span><input type="text" id="matricule" name="matricule" maxlength="20" value="<?= h($etudiant['matricule']) ?>" required></label>
        <label class="field" for="nom"><span>Nom <b>*</b></span><input type="text" id="nom" name="nom" maxlength="50" value="<?= h($etudiant['nom']) ?>" required></label>
        <label class="field" for="prenom"><span>Prénom <b>*</b></span><input type="text" id="prenom" name="prenom" maxlength="50" value="<?= h($etudiant['prenom']) ?>" required></label>
        <label class="field" for="date_naissance"><span>Date de naissance <b>*</b></span><input type="date" id="date_naissance" name="date_naissance" value="<?= h($etudiant['date_naissance']) ?>" required></label>
        <label class="field" for="email"><span>Email <b>*</b></span><input type="email" id="email" name="email" maxlength="100" value="<?= h($etudiant['email']) ?>" required></label>
        <label class="field" for="id_filiere"><span>Filière <b>*</b></span><select id="id_filiere" name="id_filiere" required><option value="">-- Choisir une filière --</option><?php foreach ($filieres as $filiere): ?><option value="<?= (int) $filiere['id_filiere'] ?>" <?= (int) $etudiant['id_filiere'] === (int) $filiere['id_filiere'] ? 'selected' : '' ?>><?= h($filiere['nom_filiere']) ?></option><?php endforeach; ?></select></label>
        <label class="field" for="id_niveau"><span>Niveau <b>*</b></span><select id="id_niveau" name="id_niveau" required><option value="">-- Choisir un niveau --</option><?php foreach ($niveaux as $niveau): ?><option value="<?= (int) $niveau['id_niveau'] ?>" <?= (int) $etudiant['id_niveau'] === (int) $niveau['id_niveau'] ? 'selected' : '' ?>><?= h($niveau['libelle']) ?></option><?php endforeach; ?></select></label>
        <p class="required-note"><b>*</b> Champs obligatoires</p>
        <div class="form-actions"><button class="button button-primary submit-button" type="submit"><?= $id > 0 ? 'Enregistrer les modifications' : 'Ajouter l’étudiant' ?> <span>→</span></button></div>
    </form>
</dialog>