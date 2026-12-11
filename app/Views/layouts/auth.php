<!doctype html>
<html lang="it">
<head>
  <?php require APP_DIR . "/Views/partials/head.php" ?>
</head>
<body class="layout-auth" data-flash="<?= htmlspecialchars($flash ?? "") ?>">
  <main class="scheda">
    <?= $contenuto ?>
  </main>
  <?php require APP_DIR . "/Views/partials/scripts.php" ?>
</body>
</html>
