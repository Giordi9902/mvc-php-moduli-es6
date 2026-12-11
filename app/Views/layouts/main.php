<!doctype html>
<html lang="it">
<head>
  <?php require APP_DIR . "/Views/partials/head.php" ?>
</head>
<body class="layout-main" data-flash="<?= htmlspecialchars($flash ?? "") ?>">
  <?php require APP_DIR . "/Views/partials/nav.php" ?>
  <main class="contenuto">
    <?= $contenuto ?>
  </main>
  <?php require APP_DIR . "/Views/partials/scripts.php" ?>
</body>
</html>
