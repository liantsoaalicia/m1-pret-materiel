<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
{
    return match ($etat) {
        'Disponible' => 'table-success',
        'Prêté'      => 'table-warning',
        'En panne'   => 'table-danger',
        default      => '',
    };
}

function url(string $chemin): string
{
    return RACINE . $chemin;
}

function vue(string $nom, array $donnees = [], string $titre = ''): void
{
    extract($donnees);

    ob_start();
    require __DIR__ . '/../templates/' . $nom . '.php';
    $contenu = ob_get_clean();

    require __DIR__ . '/../templates/layout.php';
}

function rediriger(string $chemin): void
{
    header('Location: ' . url($chemin));
    exit;
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['message' => $message], 'Erreur ' . $code);
    exit;
}
