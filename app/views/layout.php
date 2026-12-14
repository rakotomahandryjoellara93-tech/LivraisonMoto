<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Coopérative de livraison</title>
<style>
body{font-family:system-ui,sans-serif;max-width:1000px;margin:1.5rem auto;padding:0 1rem;color:#222}
nav a{margin-right:1rem;font-weight:bold}
table{width:100%;border-collapse:collapse;margin-bottom:1.5rem}
th,td{padding:.4rem .5rem;border-bottom:1px solid #ddd;text-align:left}
td.n,th.n{text-align:right}
th{background:#222E76;color:#fff}a{color:#222E76}
tfoot td{font-weight:bold;background:#f2f2f2}
form p{margin:.4rem 0}.grid{display:flex;flex-wrap:wrap;gap:.8rem}.grid p{margin:0}
.ok{color:#060;background:#e6f4e6;padding:.5rem}.err{color:#b00;background:#fbeaea;padding:.5rem}
</style>
</head>
<body>
<?php if (!empty($_SESSION['user'])): ?>
<p style="text-align:right">Connecté : <?= e($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></p>
<nav>
  <a href="/">Tournées</a><a href="/benefices">Bénéfices</a>
  <a href="/pannes">Pannes</a><a href="/salaires">Salaires</a>
</nav>
<?php endif; ?>
<?php if (!empty($_SESSION['flash'])): ?><p class="ok"><?= e($_SESSION['flash']) ?></p><?php unset($_SESSION['flash']); endif; ?>
<?php if (!empty($errors)): ?><div class="err"><ul><?php foreach ($errors as $m): ?><li><?= e($m) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<?= $content ?></body>
</html>
