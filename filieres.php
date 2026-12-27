<?php
declare(strict_types=1);

require_once __DIR__ . '/connexion.php';
define('PAGE_FILIERES', true);

ob_start();
require __DIR__ . '/filiere_form.php';
$formulaire = ob_get_clean();

$filieres = $pdo->query('SELECT id_filiere, nom_filiere FROM filieres ORDER BY nom_filiere')->fetchAll();
$compteurs = [
    'etudiants' => (int) $pdo->query('SELECT COUNT(*) FROM etudiants')->fetchColumn(),
    'filieres' => count($filieres),
    'niveaux' => (int) $pdo->query('SELECT COUNT(*) FROM niveaux')->fetchColumn(),
];
$titre = 'Filières';
$active_page = 'filieres';
include __DIR__ . '/header.php';
?>
<section class="page-heading">
    <div><p class="eyebrow">RÉFÉRENTIEL ACADÉMIQUE</p><h1>Filières</h1><p class="subtitle">Gérez les filières de l’établissement.</p></div>
    <button class="button button-primary" type="button" data-open-form><span>+</span> Ajouter une filière</button>
</section>
<?php afficher_message(); ?>
<section class="metrics" aria-label="Résumé des données">
    <article class="metric metric-main"><span class="metric-label">ÉTUDIANTS INSCRITS</span><strong><?= h($compteurs['etudiants']) ?></strong><span class="metric-foot">dans l’établissement</span><span class="metric-decoration">01</span></article>
    <article class="metric metric-green"><span class="metric-label">FILIÈRES</span><strong><?= h($compteurs['filieres']) ?></strong><span class="metric-foot">référencées</span></article>
    <article class="metric metric-yellow"><span class="metric-label">NIVEAUX</span><strong><?= h($compteurs['niveaux']) ?></strong><span class="metric-foot">d’études configurés</span></article>
</section>
<div class="content-grid">
    <section class="panel list-panel">
        <div class="panel-heading"><div><h2>Liste des filières</h2><p><?= count($filieres) ?> résultat<?= count($filieres) > 1 ? 's' : '' ?></p></div><span class="table-tag">FILIÈRES</span></div>
        <div class="table-wrap"><table><thead><tr><th>N°</th><th>Nom de la filière</th><th class="actions-heading">Actions</th></tr></thead><tbody>
        <?php if ($filieres === []): ?>
            <tr><td class="empty-state" colspan="3"><span class="empty-icon">—</span><strong>Aucune filière enregistrée</strong><span>Ajoutez une première filière avec le formulaire.</span></td></tr>
        <?php else: foreach ($filieres as $filiere): ?>
            <tr><td><?= (int) $filiere['id_filiere'] ?></td><td><?= h($filiere['nom_filiere']) ?></td><td class="row-actions">
                <a class="icon-button edit-button" href="?edit=<?= (int) $filiere['id_filiere'] ?>&amp;open_form=1" title="Modifier" aria-label="Modifier cette filière">✎</a>
                <form method="post" action="filiere_supprimer.php" onsubmit="return confirm('Supprimer définitivement cette filière ?');">
                    <input type="hidden" name="csrf_token" value="<?= h(jeton_csrf()) ?>"><input type="hidden" name="id" value="<?= (int) $filiere['id_filiere'] ?>">
                    <button type="submit" class="icon-button delete-button" title="Supprimer" aria-label="Supprimer cette filière">×</button>
                </form>
            </td></tr>
        <?php endforeach; endif; ?>
        </tbody></table></div>
    </section>
    <?= $formulaire ?>
</div>
<footer class="page-footer"><span>UADB <b>·</b> Gestion des étudiants</span><span>Administration académique</span></footer>
<?php include __DIR__ . '/footer.php'; ?>