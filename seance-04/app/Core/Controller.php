<?php
namespace App\Core;

abstract class Controller //abstract : on ne cree jamais de controller directement, il sert de class de base aux autres
{
    protected Request $requete;

    public function __construct(Request $requete)
    {
        $this->requete = $requete;
    }

    // protected : accessible dans cette class et de celles qui en heritent
    protected function vue(string $gabarit, array $donnees = [], string $titre = ''): void
    {
        extract($donnees);

        ob_start();
        require RACINE . '/app/Views/' . $gabarit . '.php';
        $contenu = ob_get_clean();

        require RACINE . '/app/Views/layout.php';
    }

    protected function rediriger(string $chemin): void
    {
        header('Location: ' . url($chemin));
        exit;
    }

    public function erreur(int $code, string $message): void
    {
        http_response_code($code);
        $this->vue('erreur', ['message' => $message], 'Erreur ' . $code);
        exit;
    }
}