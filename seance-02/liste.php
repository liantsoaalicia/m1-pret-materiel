<?php

require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();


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
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01" aria-controls="navbarTogglerDemo01" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <a class="navbar-brand" href="#">Prêt de matériel</a>
      <div class="collapse navbar-collapse" id="navbarTogglerDemo01">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="liste.html">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
          </li>
        </ul>
      </div>

      <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButtonLight" data-bs-toggle="dropdown" aria-expanded="false">
          Choisir le thème
        </button>
        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButtonLight">
          <li><a class="dropdown-item" href="#" data-theme="light">Light</a></li>
          <li><a class="dropdown-item" href="#" data-theme="dark">Dark</a></li>
        </ul>
      </div>

    </div>
  </nav>

  <main class="container py-4">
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
  </main>

  <span class="border"></span>
  <footer class="container py-4">
    <p class="text-secondary text-center">© 2026 ITUniversity</p>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    const html = document.documentElement;

    html.setAttribute("data-bs-theme", localStorage.getItem("theme") || "light");

    document.querySelectorAll("[data-theme]").forEach((lien) => {
      lien.addEventListener("click", (e) => {
        e.preventDefault();
        const theme = lien.dataset.theme;
        html.setAttribute("data-bs-theme", theme);
        localStorage.setItem("theme", theme);
      });
    });
  </script>
</body>
</html>