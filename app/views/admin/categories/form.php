<?php
/** @var array<string, mixed> $category */
/** @var array<int, string> $errors */
/** @var string $action */
/** @var string $csrfToken */
$isEditing = (int) ($category['id'] ?? 0) > 0;
?>
<div class="mb-3">
    <a href="/admin/categories">&larr; Retour aux catégories</a>
    <h1 class="h3 mt-2"><?= $isEditing ? 'Modifier la catégorie' : 'Ajouter une catégorie' ?></h1>
</div>

<?php if ($errors !== []): ?>
    <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" class="bg-white border rounded p-3">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="mb-3">
        <label class="form-label" for="nom">Nom</label>
        <input class="form-control" id="nom" name="nom" maxlength="80" required value="<?= htmlspecialchars((string) ($category['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
    </div>
    <button class="btn btn-primary" type="submit"><?= $isEditing ? 'Enregistrer' : 'Ajouter la catégorie' ?></button>
    <a class="btn btn-outline-secondary" href="/admin/categories">Annuler</a>
</form>