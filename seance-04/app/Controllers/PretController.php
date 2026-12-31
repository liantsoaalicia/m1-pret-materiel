<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Equipement;
use App\Models\Pret;

class PretController extends Controller
{
    public function formulaire(): void
    {
        $this->afficherFormulaire([
            'equipement_id' => (int) $this->requete->get('equipement_id'),
        ]);
    }

    public function enregistrer(): void
    {
        $valeurs = [
            'equipement_id' => (int) $this->requete->post('equipement'),
            'emprunteur'    => $this->requete->post('emprunteur'),
            'email'         => $this->requete->post('email'),
            'date_sortie'   => $this->requete->post('date_sortie'),
            'date_retour'   => $this->requete->post('date_retour'),
            'remarques'     => $this->requete->post('remarques'),
        ];

        $erreurs = Pret::valider($valeurs);

        if ($erreurs) {
            $this->afficherFormulaire($valeurs, $erreurs);
            return;
        }

        Pret::enregistrer($valeurs);
        $this->rediriger('/equipements/' . $valeurs['equipement_id']);
    }

    public function retour(int $id): void
    {
        $pret = Pret::trouver($id);

        if (!$pret) {
            $this->erreur(404, "Ce prêt n'existe pas.");
        }

        if ($pret['date_retour_effective'] !== null) {
            $this->erreur(409, "Ce prêt a déjà été rendu.");
        }

        $date = $this->requete->post('date_retour_effective');

        if ($date === '') {
            $this->erreur(400, "La date de retour est obligatoire.");
        }

        Pret::rendre($id, $date);
        $this->rediriger('/equipements/' . $pret['equipement_id']);
    }

    private function afficherFormulaire(array $valeurs, array $erreurs = []): void
    {
        $this->vue('formulaire', [
            'equipements'   => Equipement::disponibles(),
            'equipement_id' => $valeurs['equipement_id'] ?? 0,
            'emprunteur'    => $valeurs['emprunteur'] ?? '',
            'email'         => $valeurs['email'] ?? '',
            'date_sortie'   => $valeurs['date_sortie'] ?? '',
            'date_retour'   => $valeurs['date_retour'] ?? '',
            'remarques'     => $valeurs['remarques'] ?? '',
            'erreurs'       => $erreurs,
        ], 'Nouveau prêt');
    }
}