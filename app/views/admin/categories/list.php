<?php
/** @var array<int, array{id: int, nom: string, produits: int}> $categories */
/** @var string|null $message */
/** @var string $csrfToken */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Catégories</h1>
    <a class="btn btn-primary" href="/admin/categories/ajout">Ajouter une catégorie</a>
</div>

<?php if (is_string($message)): ?>
    <div class="alert <?= strpos($message, 'ne peut pas') !== false ? 'alert-warning' : 'alert-info' ?>" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="table-responsive bg-white border rounded">
    <table class="table table-striped align-middle mb-0">
        <thead><tr><th>ID</th><th>Nom</th><th>Produits</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($categories as $category): ?>
                <tr>
                    <td><?= $category['id'] ?></td>
                    <td><?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= $category['produits'] ?></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="/admin/categories/<?= $category['id'] ?>/modifier">Modifier</a>
                        <form class="d-inline" method="post" action="/admin/categories/<?= $category['id'] ?>/supprimer">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>