<?php
namespace App\Models;

use App\Core\Database;

class Equipement
{
    public static function trouver(int $id): array|false
    {
        $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE id = :id');
        $stmt->execute([':id' => $id]);
        return $stmt->fetch();
    }   

    public static function tous(string $designation = '', string $etat = ''): array {
        $conditions = [];
        $valeurs = [];

        if ($designation !== '') {
            $conditions[] = 'designation LIKE ?';
            $valeurs[] = '%' . $designation . '%';
        }

        if ($etat !== '') {
            $conditions[] = 'etat = ?';
            $valeurs[] = $etat;
        }

        $sql = 'SELECT * FROM equipements';

        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY reference';

        $stmt = Database::connexion()->prepare($sql);
        $stmt->execute($valeurs);
        return $stmt->fetchAll();
    }

    public static function disponibles(): array {
        $stmt = Database::connexion()->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
        return $stmt->fetchAll();
    }

    public static function estDisponible(int $id): bool {
        $equipement = self::trouver($id);
        if($equipement['etat'] === 'Disponible') return true;
        return false;
    }

    public static function decompte(): array {
        return Database::connexion()->query("SELECT etat, COUNT(*) FROM equipements GROUP BY etat")
                                    ->fetchAll(\PDO::FETCH_KEY_PAIR);
    }

    public static function changerEtat(int $id, string $etat): void {
        $stmt = Database::connexion()->prepare(
            'UPDATE equipements SET etat = :etat WHERE id = :id'
        );
        $stmt->execute([':etat' => $etat, ':id' => $id]);
    }

}