<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> — <?= e(NOM_APPLICATION) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= url('/css/style.css') ?>" rel="stylesheet">
</head>
<body>

  <?php $actuel = chemin_courant(); ?>

  <nav class="navbar navbar-expand-md">
    <div class="container">
      <a class="navbar-brand" href="<?= url('/') ?>"><?= e(NOM_APPLICATION) ?></a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
              data-bs-target="#menu" aria-controls="menu"
              aria-expanded="false" aria-label="Ouvrir la navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="menu">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a class="nav-link <?= str_starts_with($actuel, '/equipements') ? 'active' : '' ?>"
               href="<?= url('/equipements') ?>">Équipements</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $actuel === '/prets/nouveau' ? 'active' : '' ?>"
               href="<?= url('/prets/nouveau') ?>">Nouveau prêt</a>
          </li>
        </ul>
      </div>

      <div class="dropdown">
        <button class="btn btn-secondary dropdown-toggle" type="button"
                id="btnTheme" data-bs-toggle="dropdown" aria-expanded="false">
          Thème
        </button>
        <ul class="dropdown-menu" aria-labelledby="btnTheme">
          <li><a class="dropdown-item" href="#" data-theme="light">Clair</a></li>
          <li><a class="dropdown-item" href="#" data-theme="dark">Sombre</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <main class="container py-4">
    <?= $contenu ?>
  </main>

  <footer class="container py-4 border-top">
    <p class="text-secondary text-center mb-0">© 2026 ITUniversity</p>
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