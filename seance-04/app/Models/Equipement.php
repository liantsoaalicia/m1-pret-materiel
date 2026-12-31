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

    public static function tous(string $recherche = ''): array {
        if($recherche) {
            printf("Recherche : "+ $recherche);
            $stmt = Database::connexion()->prepare('SELECT * FROM equipements WHERE designation LIKE :recherche ORDER BY reference');
            $stmt->execute([':recherche' => '%'.$recherche.'%']);
        } else {
            printf("Pas de recherche");
            $stmt = Database::connexion()->query('SELECT * FROM equipements ORDER BY reference');
        }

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

}