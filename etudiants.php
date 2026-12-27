<?php
declare(strict_types=1);

require_once __DIR__ . '/connexion.php';
define('PAGE_ETUDIANTS', true);

// Le tampon garde le formulaire en mémoire jusqu'à son emplacement dans la page.
// Le fichier du formulaire peut ainsi traiter un POST avant l'envoi du HTML.
ob_start();
require __DIR__ . '/etudiant_form.php';
$formulaire = ob_get_clean();

// Les jointures affichent les noms liés plutôt que leurs identifiants numériques.
$etudiants = $pdo->query(
    'SELECT e.id_etudiant, e.matricule, e.nom, e.prenom, e.date_naissance, e.email,
            f.nom_filiere, n.libelle
     FROM etudiants e
     INNER JOIN filieres f ON e.id_filiere = f.id_filiere
     INNER JOIN niveaux n ON e.id_niveau = n.id_niveau
     ORDER BY e.nom, e.prenom'
)->fetchAll();

$compteurs = [
    'etudiants' => count($etudiants),
    'filieres' => (int) $pdo->query('SELECT COUNT(*) FROM filieres')->fetchColumn(),
    'niveaux' => (int) $pdo->query('SELECT COUNT(*) FROM niveaux')->fetchColumn(),
];
$titre = 'Étudiants';
$active_page = 'etudiants';
include __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">RÉFÉRENTIEL ACADÉMIQUE</p><h1>Étudiants</h1><p class="subtitle">Consultez et gérez les étudiants de l’établissement.</p></div>
    <button class="button button-primary" type="button" data-open-form><span>+</span> Ajouter un étudiant</button>
</section>
<?php afficher_message(); ?>
<section class="metrics" aria-label="Résumé des données">
    <article class="metric metric-main"><span class="metric-label">ÉTUDIANTS INSCRITS</span><strong><?= h($compteurs['etudiants']) ?></strong><span class="metric-foot">dans l’établissement</span><span class="metric-decoration">01</span></article>
    <article class="metric metric-green"><span class="metric-label">FILIÈRES</span><strong><?= h($compteurs['filieres']) ?></strong><span class="metric-foot">référencées</span></article>
    <article class="metric metric-yellow"><span class="metric-label">NIVEAUX</span><strong><?= h($compteurs['niveaux']) ?></strong><span class="metric-foot">d’études configurés</span></article>
</section>
<div class="content-grid">
    <section class="panel list-panel">
        <div class="panel-heading"><div><h2>Liste des étudiants</h2><p><?= count($etudiants) ?> résultat<?= count($etudiants) > 1 ? 's' : '' ?></p></div><span class="table-tag">ÉTUDIANTS</span></div>
        <div class="table-wrap"><table><thead><tr>
            <th>Matricule</th><th>Nom</th><th>Prénom</th><th>Date de naissance</th><th>Email</th><th>Filière</th><th>Niveau</th><th class="actions-heading">Actions</th>
        </tr></thead><tbody>
        <?php if ($etudiants === []): ?>
            <tr><td class="empty-state" colspan="8"><span class="empty-icon">—</span><strong>Aucun étudiant enregistré</strong><span>Ajoutez un premier étudiant avec le formulaire.</span></td></tr>
        <?php else: foreach ($etudiants as $etudiant): ?>
            <tr>
                <td><?= h($etudiant['matricule']) ?></td><td><?= h($etudiant['nom']) ?></td><td><?= h($etudiant['prenom']) ?></td>
                <td><?= h($etudiant['date_naissance']) ?></td><td><?= h($etudiant['email']) ?></td>
                <td><?= h($etudiant['nom_filiere']) ?></td><td><?= h($etudiant['libelle']) ?></td>
                <td class="row-actions">
                    <a class="icon-button edit-button" href="?edit=<?= (int) $etudiant['id_etudiant'] ?>&amp;open_form=1" title="Modifier" aria-label="Modifier cet étudiant">✎</a>
                    <form method="post" action="etudiant_supprimer.php" onsubmit="return confirm('Supprimer définitivement cet étudiant ?');">
                        <input type="hidden" name="csrf_token" value="<?= h(jeton_csrf()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $etudiant['id_etudiant'] ?>">
                        <button type="submit" class="icon-button delete-button" title="Supprimer" aria-label="Supprimer cet étudiant">×</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody></table></div>
    </section>
    <?= $formulaire ?>
</div>
<footer class="page-footer"><span>UADB <b>·</b> Gestion des étudiants</span><span>Administration académique</span></footer>
<?php include __DIR__ . '/footer.php'; ?>