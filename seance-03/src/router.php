<?php

function motif_depuis_chemin(string $chemin): string
{
    $motif = preg_quote($chemin, '#');
    $motif = str_replace('\{id\}', '(\d+)', $motif);
    return '#^' . $motif . '$#';
}

function repartir(string $methode, string $chemin, array $routes): void
{
    $chemin_connu = false;

    foreach ($routes as [$methode_route, $motif, $action]) {
        if (preg_match(motif_depuis_chemin($motif), $chemin, $trouve) !== 1) {
            continue;
        }
        $chemin_connu = true;

        if ($methode_route !== $methode) {
            continue;
        }

        array_shift($trouve);
        $action(...array_map('intval', $trouve));
        return;
    }

    if ($chemin_connu) {
        erreur(405, 'Méthode non autorisée pour cette adresse.');
    }
    erreur(404, 'Page introuvable.');
}