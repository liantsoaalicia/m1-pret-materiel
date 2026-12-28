<?php
const DB_FILE = __DIR__ . '/../data/pret.sqlite';

function connecter(): PDO
{
    $pdo = new PDO('sqlite:' . DB_FILE);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
    return $pdo;
}

// Échappe un texte avant affichage dans une page HTML
function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function _insertPret(PDO $pdo, $equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $date_retour_effective, $remarques) {
    $sql = "INSERT INTO prets(equipement_id, emprunteur, email, date_sortie, date_retour_prevue, date_retour_effective, remarques) VALUES 
    (?,?,?,?,?,?,?)";
    $statement = $pdo->prepare($sql);
    $statement->execute([$equipement_id, $emprunteur, $email, $date_sortie, $date_retour_prevue, $date_retour_effective, $remarques]);
}

function getEquipmentById(PDO $pdo, $id) {
    $statement = $pdo->query('SELECT * FROM equipements WHERE id = ?');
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
    $statement = $pdo->query("SELECT * FROM prets WHERE equipement_id = ? ORDER BY date_sortie DESC");
    $statement->execute([$equipement_id]);
    return $statement->fetchAll();
}   

function searchEquipment(PDO $pdo, $q) {
    $sql = "SELECT * FROM equipements WHERE designation LIKE ? ORDER BY reference ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute(['%' . $q . '%']);
    return $stmt->fetchAll();
    //  $sql = "SELECT * FROM equipements WHERE designation LIKE '%$q%' ORDER BY reference";
    // echo "<pre>" . e($sql) . "</pre>";   // pour voir la requête
    // return $pdo->query($sql)->fetchAll();
}

function enregistrerRetour(PDO $pdo, $pret_id, $date_retour_effective, $equipement_id) {
    $sql = "UPDATE prets SET date_retour_effective = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$date_retour_effective, $pret_id]);

    $etat = 'Disponible';
    _updateStateEquipment($pdo, $equipement_id, $etat);
}