<?php
namespace App\Models;

use App\Core\Database;

class Pret
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM prets WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }

    public static function deEquipement(int $equipement_id): array
    {
        $stmt = Database::connexion()->prepare(
            'SELECT * FROM prets WHERE equipement_id = :id ORDER BY date_sortie DESC'
        );
        $stmt->execute([':id' => $equipement_id]);
        return $stmt->fetchAll();
    }

    public static function valider(array $valeurs): array
    {
        $erreurs = [];

        if ($valeurs['emprunteur'] === '') {
            $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
        }

        if (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'e-mail n'est pas valide.";
        }

        if ($valeurs['date_sortie'] === '' || $valeurs['date_retour'] === '') {
            $erreurs[] = "Les deux dates sont obligatoires.";
        } elseif ($valeurs['date_retour'] < $valeurs['date_sortie']) {
            $erreurs[] = "Le retour prévu ne peut pas précéder la sortie.";
        }

        $equipement = Equipement::trouver($valeurs['equipement_id']);

        if (!$equipement || $equipement['etat'] !== 'Disponible') {
            $erreurs[] = "Cet équipement n'est pas disponible.";
        }

        return $erreurs;
    }

    public static function enregistrer(array $valeurs): void
    {
        $pdo = Database::connexion();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'INSERT INTO prets
                 (equipement_id, emprunteur, email, date_sortie, date_retour_prevue, remarques)
                 VALUES (:equipement_id, :emprunteur, :email, :date_sortie, :date_retour, :remarques)'
            );

            $stmt->execute([
                ':equipement_id' => $valeurs['equipement_id'],
                ':emprunteur'    => $valeurs['emprunteur'],
                ':email'         => $valeurs['email'],
                ':date_sortie'   => $valeurs['date_sortie'],
                ':date_retour'   => $valeurs['date_retour'],
                ':remarques'     => $valeurs['remarques'],
            ]);

            Equipement::changerEtat($valeurs['equipement_id'], 'Prêté');

            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }

    public static function rendre(int $id, string $date): void
    {
        $pdo = Database::connexion();

        $pdo->beginTransaction();

        try {
            $stmt = $pdo->prepare(
                'UPDATE prets SET date_retour_effective = :date WHERE id = :id'
            );
            $stmt->execute([':date' => $date, ':id' => $id]);

            $stmt = $pdo->prepare(
                'UPDATE equipements SET etat = :etat
                 WHERE id = (SELECT equipement_id FROM prets WHERE id = :id)'
            );
            $stmt->execute([':etat' => 'Disponible', ':id' => $id]);

            $pdo->commit();
        } catch (\PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}