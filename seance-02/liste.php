<?php

require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = getAllEquipments($pdo);

$titre = 'Équipements';
$page = "liste";
include __DIR__ . '/inc/header.php';
?>

<h2>Équipements</h2>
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