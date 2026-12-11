<nav class="nav">
  <a href="/" class="nav__marchio">Agenda</a>
  <a href="/">Home</a>
  <?php if (!empty($utente)): ?>
    <a href="/dashboard">Dashboard</a>
  <?php else: ?>
    <a href="/login">Accedi</a>
  <?php endif ?>
</nav>
