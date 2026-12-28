<?php

require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = getAllEquipments($pdo);
$q = isset($_GET['q']) ? $_GET['q'] : '';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $equipements = searchEquipment($pdo, $q);
}

$titre = 'Équipements';
$page = "liste";
include __DIR__ . '/inc/header.php';
?>

<h2>Équipements</h2>
<form method="get" class="mb-3">
  <div class="input-group">
    <input type="text" name="q" class="form-control" placeholder="Rechercher une désignation" value="<?= e($q) ?>">
    <select id="etat" name="etat" class="form-control">
      <option value="">État</option>
      <option value="Disponible">Disponible</option>
      <option value="Prêté">Prêté</option>
      <option value="En panne">En panne</option>
    </select>
    <button class="btn btn-outline-primary" type="submit">Rechercher</button>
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