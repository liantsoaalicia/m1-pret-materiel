<?php

function action_accueil(): void
{
    vue('accueil', [], 'Accueil');
}

function action_liste(): void
{
    $pdo  = connecter();
    $designation    = $_GET['designation']    ?? '';
    $etat = $_GET['etat'] ?? '';

    vue('liste', [
        'equipements' => searchEquipment($pdo, $designation, $etat),
        'designation'           => $designation,
        'etat'        => $etat,
    ], 'Équipements');
}

function action_detail(int $id): void
{
    $pdo = connecter();
    $equipement = getEquipmentById($pdo, $id);

    if (!$equipement) {
        erreur(404, "Cet équipement n'existe pas.");
    }

    vue('detail', [
        'equipment'  => $equipement,
        'historiques' => getHistoriquePret($pdo, $id),
    ], $equipement['reference']);
}

function action_formulaire(): void
{
    $pdo = connecter();

    vue('formulaire', [
        'equipements'   => getAllAvailableEquipments($pdo),
        'equipement_id' => (int) ($_GET['equipement_id'] ?? 0),
        'emprunteur'    => '',
        'email'         => '',
        'date_sortie'   => '',
        'date_retour'   => '',
        'remarques'     => '',
        'erreurs'       => [],
    ], 'Nouveau prêt');
}

function action_enregistrer(): void
{
    $pdo = connecter();

    $emprunteur    = trim($_POST['emprunteur'] ?? '');
    $email         = trim($_POST['email'] ?? '');
    $equipement_id = (int) ($_POST['equipement'] ?? 0);
    $date_sortie   = $_POST['date_sortie'] ?? '';
    $date_retour   = $_POST['date_retour'] ?? '';
    $remarques     = trim($_POST['remarques'] ?? '');

    $erreurs = [];

    if ($emprunteur === '') {
        $erreurs[] = "Le nom de l'emprunteur est obligatoire.";
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'e-mail n'est pas valide.";
    }

    if ($date_sortie === '' || $date_retour === '') {
        $erreurs[] = "Les deux dates sont obligatoires.";
    } elseif ($date_retour < $date_sortie) {
        $erreurs[] = "Le retour prévu ne peut pas précéder la sortie.";
    }

    $choisi = getEquipmentById($pdo, $equipement_id);
    if (!$choisi || $choisi['etat'] !== 'Disponible') {
        $erreurs[] = "Cet équipement n'est pas disponible.";
    }

    if ($erreurs) {
        vue('formulaire', [
            'equipements'   => getAllAvailableEquipments($pdo),
            'equipement_id' => $equipement_id,
            'emprunteur'    => $emprunteur,
            'email'         => $email,
            'date_sortie'   => $date_sortie,
            'date_retour'   => $date_retour,
            'remarques'     => $remarques,
            'erreurs'       => $erreurs,
        ], 'Nouveau prêt');
        return;
    }

    validatePret($pdo, $equipement_id, $emprunteur, $email,
                 $date_sortie, $date_retour, null, $remarques);

    rediriger('/equipements/'.$choisi['id']);
}

function action_retour(int $id): void
{
    $pdo = connecter();
    $pret = getPretById($pdo, $id);

    if(!$pret) {
        erreur(404, "Ce prêt n'existe pas.");
    }

    if($pret['date_retour_effective'] !== null) {
        erreur(409, "Ce prêt a déjà été rendu.");
    }

    $equipement_id = $_POST['equipement_id'];
    $date = $_POST['date_retour_effective'] ?? '';

    if ($date === '') {
        erreur(400, "La date de retour est obligatoire.");
    }

    enregistrerRetour($pdo, $id, $date, $equipement_id);

    rediriger('/equipements');
}