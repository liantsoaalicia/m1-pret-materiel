<h2>Nouveau prêt</h2>
<form action="<?= url('/prets/nouveau') ?>" method="post">

<div class="mb-3">
    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
    <input type="text" id="emprunteur" name="emprunteur" class="form-control" value="<?= e($emprunter) ?>">
</div>

<div class="mb-3">
    <label for="email" class="form-label">E-mail</label>
    <input type="text" id="email" name="email" class="form-control" value="<?= e($email) ?>">
</div>

<div class="mb-3">
    <label for="equipement" class="form-label">Équipement</label>
    <select id="equipement" name="equipement" class="form-control">
        <?php foreach($equipments as $e) : ?>
            <option value="<?= $e['id']?>" <?= $e['id'] == $equipement_id ? 'selected' : '' ?>>
                <?= e($e['designation']) ?>
            </option>
        <?php endforeach ?>
    </select>
</div>

<div class="row">
    <div class="col-md-6">
        <label for="date_sortie" class="form-label">Date de sortie</label>
        <input type="date" id="date_sortie" name="date_sortie" class="form-control" value="<?= e($date_sortie) ?>">        
    </div>

    <div class="col-md-6">
        <label for="date_retour" class="form-label">Retour prévu</label>
        <input type="date" id="date_retour" name="date_retour" class="form-control" value="<?= e($date_retour) ?>">
    </div>
</div>

<div class="mb-3">
    <label for="remarques" class="form-label">Remarques</label>
    <textarea id="remarques" name="remarques" rows="3" class="form-control"><?= e($remarques) ?></textarea>
</div>

<button type="submit" class="btn btn-primary">Enregistrer le prêt</button>
</form>

<?php if ($erreur): ?>
    <div class="alert alert-danger"><?= e($erreur) ?></div>
<?php endif; ?>

<?php if (count($erreurs) > 0): ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($erreurs as $err): ?>
                <li><?= e($err) ?></li>
            <?php endforeach ?>
        </ul>
    </div>
<?php endif; ?>