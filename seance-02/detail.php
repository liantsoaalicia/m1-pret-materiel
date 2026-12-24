<?php 
require __DIR__ . '/inc/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$pdo = connecter();
$equipment = $id > 0 ? getEquipmentById($pdo, $id) : false;

if(!$equipment) {
  http_response_code(404);
  $erreur = "Cet équipement n'existe pas.";
} else {
  $historiques = getHistoriquePret($pdo, $id);
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Équipements | Prêt de matériel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet">
</head>
<body>

  <nav class="navbar navbar-expand-md">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Navigation</a>
    </div>
  </nav>

  <main class="container">
    <a href="liste.php" class="text-start text-decoration-none">← Retour à la liste</a>
    
    <div class="card">
      <?php if (!$equipment): ?>
        <div class="alert alert-danger mt-3"><?= e($erreur) ?></div>
      <?php else: ?>
        <div class="card-body">
          <h6 class="card-subtitle mb-2 text-body-secondary"><?= $equipment['reference'] ?> · <?= $equipment['designation'] ?> 
            <span class="<?= 
              match ($equipment['etat']) {
                'Disponible' => 'text-bg-success',
                'Prêté' => 'text-bg-warning',
                'En panne' => 'text-bg-danger',
              }
            ?>">
              <?= $equipment['etat'] ?>
            </span> 
          </h6>
          <!-- <p class="card-text">Salle B12 · acheté en 2023</p> -->
          <a href="formulaire.php?id=<?= (int) $equipment['id'] ?>" 
          class="btn btn-primary <?= $equipment['etat'] !== 'Disponible' ? 'disabled' : '' ?>" 
          <?= $equipment['etat'] !== 'Disponible' ? 'aria-disabled="true" tabindex="-1"' : '' ?> >
            Emprunter
          </a>
        </div>

        <h2>Historique des prêts</h2>
        <ul>
        <?php foreach($historiques as $h) : ?>
          <li> <?= $h['emprunteur'] ?> : <?= $h['date_sortie'] ?> -> <?= $h['date_retour_prevue'] ?> (Date de retour effective : <?= $h['date_retour_effective'] ?> ) </li>
        <?php endforeach ?>
        </ul> 
        
      <?php endif ?>
    </div>


</main>
 
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>