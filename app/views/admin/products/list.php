<?php
/** @var array<int, array{id: int, nom: string, prix: float, categorie_nom: string, photo: string}> $products */
/** @var string|null $message */
/** @var string $csrfToken */
?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h3 mb-0">Produits</h1>
    <a class="btn btn-primary" href="/admin/produits/ajout">Ajouter un produit</a>
</div>

<?php if (is_string($message)): ?>
    <div class="alert alert-info" role="status"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
<?php endif; ?>

<div class="table-responsive bg-white border rounded">
    <table class="table table-striped align-middle mb-0">
        <thead>
            <tr><th>ID</th><th>Produit</th><th>Prix</th><th>Catégorie</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <?php
                $photoPath = $product['photo'];
                $photoUrl = strpos($photoPath, 'uploads/') === 0
                    ? '/' . $photoPath
                    : '/assets/images/' . rawurlencode(basename($photoPath));
                ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td>
                        <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="" width="48" height="48" class="rounded object-fit-cover me-2">
                        <?= htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td>$<?= number_format($product['prix'], 2, '.', '') ?></td>
                    <td><?= htmlspecialchars($product['categorie_nom'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-nowrap">
                        <a class="btn btn-sm btn-outline-primary" href="/admin/produits/<?= $product['id'] ?>/modifier">Modifier</a>
                        <form class="d-inline" method="post" action="/admin/produits/<?= $product['id'] ?>/supprimer">
                            <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if ($products === []): ?>
                <tr><td colspan="5" class="text-center py-4">Aucun produit.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>