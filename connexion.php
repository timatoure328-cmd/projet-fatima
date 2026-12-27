<?php
declare(strict_types=1);

// Les messages temporaires et le jeton de formulaire sont conservés entre deux pages.
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/config.php';

/** Protège les textes affichés dans le HTML contre l'injection de balises. */
function h(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Prépare un jeton que les formulaires enverront avec les actions sensibles. */
function jeton_csrf(): string
{
    $_SESSION['csrf_token'] ??= bin2hex(random_bytes(32));
    return $_SESSION['csrf_token'];
}

/** Vérifie que le formulaire reçu a été généré par cette session. */
function verifier_csrf(): bool
{
    return isset($_SESSION['csrf_token'], $_POST['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], (string) $_POST['csrf_token']);
}

/** Affiche uniquement les messages connus afin de ne jamais afficher un texte arbitraire. */
function afficher_message(): void
{
    $messages = [
        'ajoute' => ['success', 'Enregistrement ajouté avec succès.'],
        'modifie' => ['success', 'Enregistrement modifié avec succès.'],
        'supprime' => ['success', 'Enregistrement supprimé avec succès.'],
        'lie' => ['error', 'Suppression impossible : cet élément est encore utilisé par des étudiants.'],
    ];

    $code = (string) ($_GET['msg'] ?? '');
    if (isset($messages[$code])) {
        [$type, $text] = $messages[$code];
        echo '<p class="notice ' . h($type) . '" role="status">' . h($text) . '</p>';
    }

    if (!empty($_SESSION['form_error'])) {
        echo '<p class="notice error" role="alert">' . h($_SESSION['form_error']) . '</p>';
        unset($_SESSION['form_error']);
    }
}

// La fonction PDO est définie dans config.php et lit les identifiants depuis l'environnement.
try {
    $pdo = database();
} catch (PDOException $exception) {
    error_log('Connexion à gestion_etudiants impossible : ' . $exception->getMessage());
    http_response_code(500);
    exit('Connexion à MySQL impossible. Vérifiez la base et les paramètres DB_HOST, DB_NAME, DB_USER et DB_PASSWORD.');
}