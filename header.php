<?php
// Chaque liste renseigne le titre, la page active et les compteurs avant d'inclure cet en-tête.
$titre = $titre ?? 'Gestion des étudiants';
$active_page = $active_page ?? 'etudiants';
$compteurs = $compteurs ?? ['etudiants' => 0, 'filieres' => 0, 'niveaux' => 0];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($titre) ?> | UADB</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="app-shell">
    <!-- Menu commun aux pages de gestion, comme le header partagé du code source. -->
    <aside class="sidebar">
        <a class="brand" href="index.php" aria-label="Université Alioune Diop de Bambey, accueil">
            <img class="brand-logo" src="assets/LOGO1_UADB.png" alt="Université Alioune Diop de Bambey">
        </a>
        <p class="nav-caption">ESPACE DE GESTION</p>
        <nav class="main-nav" aria-label="Navigation principale">
            <a class="nav-link <?= $active_page === 'etudiants' ? 'active' : '' ?>" href="etudiants.php"><span class="nav-icon">ET</span><span>Étudiants</span><span class="nav-count"><?= h($compteurs['etudiants']) ?></span></a>
            <a class="nav-link <?= $active_page === 'filieres' ? 'active' : '' ?>" href="filieres.php"><span class="nav-icon">FI</span><span>Filières</span><span class="nav-count"><?= h($compteurs['filieres']) ?></span></a>
            <a class="nav-link <?= $active_page === 'niveaux' ? 'active' : '' ?>" href="niveaux.php"><span class="nav-icon">NI</span><span>Niveaux</span><span class="nav-count"><?= h($compteurs['niveaux']) ?></span></a>
        </nav>
        <div class="sidebar-note"><span class="status-dot"></span> Base de données locale</div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <span class="breadcrumb">Administration <span>/</span> <?= h($titre) ?></span>
            <span class="profile"><span class="profile-avatar">A</span> Administrateur</span>
        </header>