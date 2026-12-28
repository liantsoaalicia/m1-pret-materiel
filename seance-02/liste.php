<?php

require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = getAllEquipments($pdo);
$designation = isset($_GET['designation']) ? $_GET['designation'] : '';
$etat = isset($_GET['etat']) ? $_GET['etat'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $equipements = searchEquipment($pdo, $designation, $etat);
}

$titre = 'Équipements';
$page = "liste";
include __DIR__ . '/inc/header.php';
?>

<h2>Équipements</h2>
<form method="get" class="row g-2 mb-3">
  <div class="col-md-5">
    <input type="text" name="designation" class="form-control" placeholder="Rechercher une désignation" value="<?= e($designation) ?>">
  </div>
  <div class="col-md-4">
    <select id="etat" name="etat" class="form-control">
      <option value="">État</option>
      <option value="Disponible">Disponible</option>
      <option value="Prêté">Prêté</option>
      <option value="En panne">En panne</option>
    </select>
  </div>
  <div class="col-md-3">
    <button class="btn btn-outline-primary" type="submit">Rechercher</button>
  </div>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-striped table-hover">
    <thead>
      <tr>
        <th>Référence</th><th>Désignation</th><th>État</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php 
        if(count($equipements) > 0) { ?>
            <?php foreach ($equipements as $eq) : ?>
              <tr>
                <td><?= e($eq['reference'])?></td>
                <td><?= e($eq['designation'])?></td>
                <td class="<?= 
                  match ($eq['etat']) {
                    'Disponible' => 'table-success',
                    'Prêté' => 'table-warning',
                    'En panne' => 'table-danger',
                  } 
                ?>">
                  <?= e($eq['etat']) ?>
                </td>
                <td><a href="detail.php?id=<?= (int) $eq['id'] ?>" class="btn btn-outline-primary">Voir</a></td>
              </tr>
            <?php endforeach ?> 
        <?php } else { ?>
          <p>Aucun équipement</p>      
        <?php } ?>
    </tbody>
  </table>
</div>
  
<?php include __DIR__ . '/inc/footer.php'; ?>