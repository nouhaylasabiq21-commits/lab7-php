<?php
// views/etudiant/create.php
/** @var array $filieres */
/** @var array $errors */
/** @var array $old */
if (!function_exists('e')) {

    function e($v) {
        return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8');
    }

}
?>

<h2>Créer un étudiant</h2>

<form method="post" action="/etudiants/store">
    <label>
        CNE
        <input name="cne" value="<?= e($old['cne']); ?>" required>
<?php if (!empty($errors['cne'])): ?>
            <small class="error"><?= e($errors['cne']); ?></small>
<?php endif; ?>
    </label>

    <label>
        Nom
        <input name="nom" value="<?= e($old['nom'] ); ?>" required>
<?php if (!empty($errors['nom'])): ?>
            <small class="error"><= e($errors['nom']); ?></small>
<?php endif; ?>
    </label>

    <label>
        Prénom
        <input name="prenom" value="<= e($old['prenom'] ?? ''); ?>" required>
<?php if (!empty($errors['prenom'])): ?>
            <small class="error"><?= e($errors['prenom']); ?></small>
<?php endif; ?>
    </label>

    <label>
        Email
        <input type="email" name="email" value="<= e($old['email'] ?? ''); ?>" required>
<?php if (!empty($errors['email'])): ?>
            <small class="error"><?= e($errors['email']); ?></small>
<?php endif; ?>
    </label>

    <label>
        Filière
        <select name="filiere_id" required>
            <option value="">-- Choisir --</option>
                        <?php foreach ($filieres as $f): ?>
                <option value="<?= (int) $f['id']; ?>"
                <?= (isset($old['filiere_id']) && (int) $old['filiere_id'] === (int) $f['id']) ? 'selected' : ''; ?>>
            <?= e(($f['code'] ).' — '.($f['libelle'] )); ?>
                </option>
        <?php endforeach; ?>
        </select>
<?php if (!empty($errors['filiere_id'])): ?>
            <small class="error"><?= e($errors['filiere_id']); ?></small>
<?php endif; ?>
    </label>

    <button type="submit">Créer</button>
    <a role="button" class="secondary" href="/etudiants">Annuler</a>
</form>