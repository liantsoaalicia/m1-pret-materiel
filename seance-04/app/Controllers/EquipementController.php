<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class EquipementController extends Controller
{
    public function liste(): void
    {
        $designation = $this->requete->get('designation');
        $etat        = $this->requete->get('etat');

        $this->vue('liste', [
            'equipements' => Equipement::tous($designation, $etat),
            'designation' => $designation,
            'etat'        => $etat,
        ], 'Équipements');
    }

    public function detail(int $id): void
    {
        $equipement = Equipement::trouver($id);

        if (!$equipement) {
            $this->erreur(404, "Cet équipement n'existe pas.");
        }

        $this->vue('detail', [
            'equipment'  => $equipement,
            'historiques' => Pret::deEquipement($id),
        ], $equipement['reference']);
    }
}