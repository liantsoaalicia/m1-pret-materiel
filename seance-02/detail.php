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

$titre = 'Détails de l\'équipements';
$page = "liste";
include __DIR__ . '/inc/header.php';
?>

<a href="liste.php" class="text-start text-decoration-none">← Retour à la liste</a>

<div class="card w-50">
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
      <li> 
        <?= $h['emprunteur'] ?> : <?= $h['date_sortie'] ?> -> <?= $h['date_retour_prevue'] ?> 
        <form action="retour.php" method="post" class="mt-2">
          <input type="hidden" name="pret_id" value="<?= (int) $h['id'] ?>">          
          <input type="hidden" name="equipement_id" value="<?= (int) $h['equipement_id'] ?>">

          <?php if($h['date_retour_effective']) : ?>
          <span class="fw-bold">Date de retour effective : <?= $h['date_retour_effective'] ?></span>
          <?php else : ?>
            <label for="retour_<?= (int) $h['id']?>" class="form-label fw-bold">Date de retour effective</label>
            
            <div class="input-group">
              <input type="date" name="date_retour_effective" id="retour_<?= (int) $h['id']?>" class="form-control">
              <button class="btn btn-outline-primary" type="submit">Enregistrer le retour</button>
            </div>
          <?php endif ?>

        </form>
      </li>
    <?php endforeach ?>
    </ul> 
    
  <?php endif ?>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>