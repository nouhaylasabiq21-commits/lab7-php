<?php // views/etudiant/index.php
/** @var array $etudiants */
/** @var int $page */
/** @var int $size */
/** @var int $total */
/** @var int $totalPages */

if (!function_exists('e')) {
  function e($v) {
    return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
  }
}

// valeurs par défaut (évite Undefined variable si render/extract a un souci)
$total = (int)($total );
$page = (int)($page );
$size = (int)($size );
$totalPages = (int)($totalPages );
$etudiants = $etudiants  [];
?>

<h2>Étudiants</h2>

<p>
  Total: <?= $total; ?> — Page <?= $page; ?>/<?= $totalPages; ?>
</p>

<p>
  <a role="button" href="/etudiants/create">Nouveau</a>
</p>

<?php if (empty($etudiants)): ?>
  <p>Aucun étudiant.</p>
<?php else: ?>

  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>CNE</th>
        <th>Nom</th>
        <th>Prénom</th>
        <th>Email</th>
        <th>Filière</th>
        <th>Actions</th>
      </tr>
    </thead>

    <tbody>
      <?php foreach ($etudiants as $e): ?>
        <tr>
          <td><?= (int)($e['id'] ); ?></td>
          <td><?= e($e['cne'] ); ?></td>
          <td><?= e($e['nom'] ); ?></td>
          <td><?= e($e['prenom'] ); ?></td>
          <td><?= e($e['email'] ); ?></td>
          <td><?= e(($e['filiere_code'] ) . ' — ' . ($e['filiere_libelle'] )); ?></td>
          <td>
            <a href="/etudiants/<?= (int)($e['id'] ); ?>">Voir</a>
            <a href="/etudiants/<?= (int)($e['id'] ); ?>/edit">Éditer</a>

            <form action="/etudiants/<?= (int)($e['id'] ); ?>/delete"
                  method="post"
                  style="display:inline"
                  onsubmit="return confirm('Supprimer ?');">
              <button type="submit">Supprimer</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <?php $base = '/etudiants?size=' . $size . '&page='; ?>
  <nav class="pagination">
    <?php if ($page > 1): ?>
      <a href="<?= e($base . ($page - 1)); ?>">« Préc.</a>
    <?php endif; ?>

    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
      <a href="<?= e($base . $p); ?>" <?= $p === $page ? 'aria-current="page"' : ''; ?>>
        <?= $p; ?>
      </a>
    <?php endfor; ?>

    <?php if ($page < $totalPages): ?>
      <a href="<?= e($base . ($page + 1)); ?>">Suiv. »</a>
    <?php endif; ?>
  </nav>

<?php endif; ?>