<?php
declare(strict_types=1);

require_once __DIR__ . '/connexion.php';
define('PAGE_NIVEAUX', true);

ob_start();
require __DIR__ . '/niveau_form.php';
$formulaire = ob_get_clean();

$niveaux = $pdo->query('SELECT id_niveau, libelle FROM niveaux ORDER BY libelle')->fetchAll();
$compteurs = [
    'etudiants' => (int) $pdo->query('SELECT COUNT(*) FROM etudiants')->fetchColumn(),
    'filieres' => (int) $pdo->query('SELECT COUNT(*) FROM filieres')->fetchColumn(),
    'niveaux' => count($niveaux),
];
$titre = 'Niveaux';
$active_page = 'niveaux';
include __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">RÉFÉRENTIEL ACADÉMIQUE</p><h1>Niveaux</h1><p class="subtitle">Gérez les niveaux d’études de l’établissement.</p></div>
    <button class="button button-primary" type="button" data-open-form><span>+</span> Ajouter un niveau</button>
</section>
<?php afficher_message(); ?>
<section class="metrics" aria-label="Résumé des données">
    <article class="metric metric-main"><span class="metric-label">ÉTUDIANTS INSCRITS</span><strong><?= h($compteurs['etudiants']) ?></strong><span class="metric-foot">dans l’établissement</span><span class="metric-decoration">01</span></article>
    <article class="metric metric-green"><span class="metric-label">FILIÈRES</span><strong><?= h($compteurs['filieres']) ?></strong><span class="metric-foot">référencées</span></article>
    <article class="metric metric-yellow"><span class="metric-label">NIVEAUX</span><strong><?= h($compteurs['niveaux']) ?></strong><span class="metric-foot">d’études configurés</span></article>
</section>
<div class="content-grid">
    <section class="panel list-panel">
        <div class="panel-heading"><div><h2>Liste des niveaux</h2><p><?= count($niveaux) ?> résultat<?= count($niveaux) > 1 ? 's' : '' ?></p></div><span class="table-tag">NIVEAUX</span></div>
        <div class="table-wrap"><table><thead><tr><th>N°</th><th>Niveau</th><th class="actions-heading">Actions</th></tr></thead><tbody>
        <?php if ($niveaux === []): ?>
            <tr><td class="empty-state" colspan="3"><span class="empty-icon">—</span><strong>Aucun niveau enregistré</strong><span>Ajoutez un premier niveau avec le formulaire.</span></td></tr>
        <?php else: foreach ($niveaux as $niveau): ?>
            <tr><td><?= (int) $niveau['id_niveau'] ?></td><td><?= h($niveau['libelle']) ?></td><td class="row-actions">
                <a class="icon-button edit-button" href="?edit=<?= (int) $niveau['id_niveau'] ?>&amp;open_form=1" title="Modifier" aria-label="Modifier ce niveau">✎</a>
                <form method="post" action="niveau_supprimer.php" onsubmit="return confirm('Supprimer définitivement ce niveau ?');">
                    <input type="hidden" name="csrf_token" value="<?= h(jeton_csrf()) ?>"><input type="hidden" name="id" value="<?= (int) $niveau['id_niveau'] ?>">
                    <button type="submit" class="icon-button delete-button" title="Supprimer" aria-label="Supprimer ce niveau">×</button>
                </form>
            </td></tr>
        <?php endforeach; endif; ?>
        </tbody></table></div>
    </section>
    <?= $formulaire ?>
</div>
<footer class="page-footer"><span>UADB <b>·</b> Gestion des étudiants</span><span>Administration académique</span></footer>
<?php include __DIR__ . '/footer.php'; ?>