<?php // views/etudiant/show.php
/** @var array $e */

if (!function_exists('e')) {
  function e($v){ return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}
?>

<h2>Étudiant #<?= (int)$e['id']; ?></h2>

<ul>
  <li>CNE : <?= e($e['cne'] ); ?></li>
  <li>Nom : <?= e($e['nom'] ); ?></li>
  <li>Prénom : <?= e($e['prenom'] ); ?></li>
  <li>Email : <?= e($e['email'] ); ?></li>
  <li>Filière : <?= e(($e['filiere_code'] ).' — '.($e['filiere_libelle'] )); ?></li>
</ul>

<p>
  <a role="button" href="/etudiants/<?= (int)$e['id']; ?>/edit">Éditer</a>
  <a role="button" class="secondary" href="/etudiants">Retour à la liste</a>

  <form action="/etudiants/<?= (int)$e['id']; ?>/delete" method="post"
        onsubmit="return confirm('Supprimer ?');">
    <button type="submit" class="contrast">Supprimer</button>
  </form>
</p>