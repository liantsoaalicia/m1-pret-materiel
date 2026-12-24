<?php 
    require __DIR__ . '/inc/db.php';

    $pdo = connecter();
    $equipments = getAllAvailableEquipments($pdo);
    $message = ''; $erreur = '';
    $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    $erreurs = [];

    $emprunter = '';
    $email = '';
    $equipement_id = $id;
    $date_sortie = '';
    $date_retour = '';
    $remarques = '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $emprunter = $_POST['emprunteur'];
        $email = $_POST['email'];
        $equipement_id = $_POST['equipement'];
        $date_sortie = $_POST['date_sortie'];
        $date_retour = $_POST['date_retour'];
        $remarques = $_POST['remarques'];

        if($emprunter === '') {
            $erreurs[] = "Le nom de l'emprunter est obligatoire.";
        } if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $erreurs[] = "L'e-mail n'est pas valide.";
        } 
        
        if ($date_sortie === '' || $date_retour === '') {
            $erreurs[] = "Les deux dates sont obligatoires.";
        } elseif ($date_retour < $date_sortie) {
            $erreurs[] = "Le retour prévu ne peut pas précéder la sortie.";
        }

        $equipementChoisi = getEquipmentById($pdo, $equipement_id);
        if($equipementChoisi['etat'] !== 'Disponible') {
            $erreurs[] = "L'equipement doit etre disponible.";
        }

        if (!$erreurs) {
            try {
                insertPret($pdo, $equipement_id, $emprunter, $email, $date_sortie, $date_retour, NULL, $remarques);
                $message = "Prêt enregistré.";
            } catch(PDOException $e) {
                $erreur = "L'enregistrement a échoué.";
            }
        }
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
  <main class="container py-4">
    <h2>Nouveau prêt</h2>
    <form action="formulaire.php" method="post">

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

    <?php if($message): ?>
        <div class="alert alert-success"><?= e($message) ?></div>
    <?php endif ?>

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
  </main>  

  <span class="border"></span>
  <footer class="container py-4">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>