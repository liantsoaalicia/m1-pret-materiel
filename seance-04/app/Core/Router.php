<?php
namespace App\Core;

class Router
{
    private array $routes;

    public function __construct(array $routes)
    {
        $this->routes = $routes;
    }

    public function repartir(Request $requete): void
    {
        $chemin  = $requete->chemin();
        $methode = $requete->methode();
        $chemin_connu = false;

        foreach ($this->routes as [$methode_route, $motif, $cible]) {
            if (preg_match($this->motif($motif), $chemin, $trouve) !== 1) {
                continue;
            }
            $chemin_connu = true;

            if ($methode_route !== $methode) {
                continue;
            }

            array_shift($trouve);

            [$classe, $action] = $cible;
            $controleur = new $classe($requete);
            $controleur->$action(...array_map('intval', $trouve));
            return;
        }

        $code = $chemin_connu ? 405 : 404;
        $message = $chemin_connu
            ? 'Méthode non autorisée pour cette adresse.'
            : 'Page introuvable.';

        $controleur = new \App\Controllers\AccueilController($requete);
        $controleur->erreur($code, $message);
    }

    private function motif(string $chemin): string
    {
        $motif = preg_quote($chemin, '#');
        $motif = str_replace('\{id\}', '(\d+)', $motif);
        return '#^' . $motif . '$#';
    }
}