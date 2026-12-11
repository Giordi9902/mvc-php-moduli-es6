<h1><?= htmlspecialchars($titolo) ?></h1>
<p>I compiti di tutte le materie in un posto solo.</p>
<?php if ($utente === null): ?>
  <p><a href="/login">Accedi</a> per vedere i tuoi.</p>
<?php else: ?>
  <p>Ciao <?= htmlspecialchars($utente["nome"]) ?>, vai alla <a href="/dashboard">dashboard</a>.</p>
<?php endif ?>
