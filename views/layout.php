<?php // views/layout.php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
// helper d'échappement (anti-XSS)
if (!function_exists('e')) {
  function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
  }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><= e($title "gestion etudiant") ?></title>

  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">

  <style>
    .container{max-width: 980px; margin: 2rem auto;}
    .pagination a{margin: 0 .25rem;}
    .error{color: #b00020;}
    table{width:100%;}
  </style>
</head>

<body>
<main class="container">
  <nav>
    <ul>
      <li><= e($appName ?? 'Gestion Étudiants') ?></li>
    </ul>
    <ul>
      <li><a href="/etudiants">Liste</a></li>
      <li><a href="/etudiants/create">Ajouter</a></li>
    </ul>
  </nav>

  <?php if (!empty($flash)): ?>
    <article><?= e($flash) ?></article>
  <?php endif; ?>

  <?php if (!empty($errors) && is_array($errors)): ?>
    <article class="error">
      <ul>
        <?php foreach ($errors as $err): ?>
          <li><?= e($err) ?></li>
        <?php endforeach; ?>
      </ul>
    </article>
  <?php endif; ?>

  <section>
    <?php echo $content; // on n'échappe pas: c'est du HTML généré par les vues ?>
  </section>
</main>
</body>
</html>