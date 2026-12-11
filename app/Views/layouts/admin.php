<!doctype html>
<html lang="it">
<head>
  <?php require APP_DIR . "/Views/partials/head.php" ?>
</head>
<body class="layout-admin" data-flash="<?= htmlspecialchars($flash ?? "") ?>">
  <aside class="laterale">
    <p class="laterale__utente"><?= htmlspecialchars($utente["nome"]) ?></p>
    <a href="/dashboard">Dashboard</a>
    <a href="/">Torna al sito</a>
    <button type="button" data-azione="logout">Esci</button>
  </aside>
  <main class="contenuto">
    <?= $contenuto ?>
  </main>
  <?php require APP_DIR . "/Views/partials/scripts.php" ?>
</body>
</html>
