<?php 

function connecter(): PDO {
    static $pdo = null;

    if($pdo === null) {
        $pdo = new PDO('sqlite:' . DB_FILE);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $pdo->exec('PRAGMA foreign_keys = ON');
    }

    return $pdo;
}

function _insertPret(PDO $pdo, $equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $date_retour_effective, $remarques) {
    $sql = "INSERT INTO prets(equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES 
    (?,?,?,?,?,?,?)";
    $statement = $pdo->prepare($sql);
    $statement->execute([$equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $date_retour_effective, $remarques]);
}

function getPretById(PDO $pdo, $id) {
    $statement = $pdo->prepare('SELECT * FROM prets WHERE id = ?');
    $statement->execute([$id]);
    return $statement->fetch();
}

function getEquipmentById(PDO $pdo, $id) {
    $statement = $pdo->prepare('SELECT * FROM equipements WHERE id = ?');
    $statement->execute([$id]);
    return $statement->fetch();
}

function getAllEquipments(PDO $pdo) {
    $statement = $pdo->query('SELECT * FROM equipements ORDER BY reference');
    return $statement->fetchAll();
}

function getAllAvailableEquipments(PDO $pdo) {
    $statement = $pdo->query("SELECT * FROM equipements WHERE etat = 'Disponible' ORDER BY reference");
    return $statement->fetchAll();
}

function _updateStateEquipment(PDO $pdo, $id, $etat) {
    $sql = 'UPDATE equipements SET etat = ? WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$etat, $id]);
}

function validatePret(PDO $pdo, $equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $date_retour_effective, $remarques) {
    _insertPret($pdo, $equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $date_retour_effective, $remarques);
    $etat = 'Prêté';
    _updateStateEquipment($pdo, $equipement_id, $etat);
}

function getHistoriquePret(PDO $pdo, $equipement_id) {
    $statement = $pdo->prepare("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC");
    $statement->execute([$equipement_id]);
    return $statement->fetchAll();
}   

function searchEquipment(PDO $pdo, $q, $etat) {
    $conditions = [];
    $valeurs = [];

    if($q !== '') {
        $conditions[] = "designation LIKE ?";
        $valeurs[] = '%' . $q . '%';
    }

    if($etat !== '') {
        $conditions[] = "etat = ?";
        $valeurs[] = $etat;
    }

    $sql = "SELECT * FROM equipements";
    
    if($conditions) {
        $sql .= " WHERE " . implode(" AND ", $conditions);
    }

    $sql .= " ORDER BY REFERENCE";

    $statement = $pdo->prepare($sql);
    $statement->execute($valeurs);
    return $statement->fetchAll();
}

function enregistrerRetour(PDO $pdo, $pret_id, $date_retour_effective, $equipement_id) {
    $sql = "UPDATE prets SET date_retour_effective = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$date_retour_effective, $pret_id]);

    $etat = 'Disponible';
    _updateStateEquipment($pdo, $equipement_id, $etat);
}

?>