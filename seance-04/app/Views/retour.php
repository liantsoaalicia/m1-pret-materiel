<?php 
require __DIR__ . '/inc/db.php';

$pdo = connecter();

$pret_id = $_POST['pret_id'];
$date_retour_effective = $_POST['date_retour_effective'];
$equipement_id = $_POST['equipement_id'];

enregistrerRetour($pdo, $pret_id, $date_retour_effective, $equipement_id);
$message = 'Retour enregistré';
header('Location: liste.php');
?>