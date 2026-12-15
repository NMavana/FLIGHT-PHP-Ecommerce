<?php
/** @var array<string, mixed> $product */
/** @var array<int, array{id: int, nom: string}> $categories */
/** @var array<int, string> $errors */
/** @var array<int, string> $removedPhotos */
/** @var string $action */
/** @var string $csrfToken */
$isEditing = (int) ($product['id'] ?? 0) > 0;
$photos = is_array($product['photos'] ?? null) ? $product['photos'] : [];
$selectedCategory = (int) ($product['categorie_id'] ?? 0);
?>
<div class="mb-3">
    <a href="/admin/produits">&larr; Retour aux produits</a>
    <h1 class="h3 mt-2"><?= $isEditing ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>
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

<form method="post" action="<?= htmlspecialchars($action, ENT_QUOTES, 'UTF-8') ?>" enctype="multipart/form-data" class="bg-white border rounded p-3">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label" for="nom">Nom</label>
            <input class="form-control" id="nom" name="nom" maxlength="120" required value="<?= htmlspecialchars((string) ($product['nom'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-4">
            <label class="form-label" for="prix">Prix</label>
            <input class="form-control" id="prix" name="prix" type="number" min="0.01" step="0.01" required value="<?= htmlspecialchars((string) ($product['prix'] ?? ''), ENT_QUOTES, 'UTF-8') ?>">
        </div>
        <div class="col-md-8">
            <label class="form-label" for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars((string) ($product['description'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="note">Note</label>
            <select class="form-select" id="note" name="note" required>
                <?php for ($rating = 1; $rating <= 5; $rating++): ?>
                    <option value="<?= $rating ?>" <?= (int) ($product['note'] ?? 5) === $rating ? 'selected' : '' ?>><?= $rating ?>/5</option>
                <?php endfor; ?>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label" for="categorie_id">Catégorie</label>
            <select class="form-select" id="categorie_id" name="categorie_id" required>
                <option value="">Choisir</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= $selectedCategory === $category['id'] ? 'selected' : '' ?>><?= htmlspecialchars($category['nom'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <?php if ($photos !== []): ?>
            <div class="col-12">
                <p class="form-label mb-2">Photos actuelles</p>
                <div class="d-flex flex-wrap gap-3">
                    <?php foreach ($photos as $photo): ?>
                        <?php
                        $photoUrl = strpos((string) $photo, 'uploads/') === 0
                            ? '/' . $photo
                            : '/assets/images/' . rawurlencode(basename((string) $photo));
                        $isRemoved = in_array($photo, $removedPhotos, true);
                        ?>
                        <label class="border rounded p-2">
                            <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="" width="100" height="100" class="d-block object-fit-cover mb-2">
                            <input type="checkbox" name="remove_photos[]" value="<?= htmlspecialchars((string) $photo, ENT_QUOTES, 'UTF-8') ?>" <?= $isRemoved ? 'checked' : '' ?>>
                            Retirer
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
        <div class="col-12">
            <label class="form-label" for="photos">Photos (2 minimum au total, 5 Mo maximum par fichier)</label>
            <input class="form-control" id="photos" name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple <?= !$isEditing ? 'required' : '' ?>>
            <div class="form-text">JPEG, PNG ou WebP. Les nouvelles photos s’ajoutent aux photos conservées.</div>
        </div>
        <div class="col-12 d-flex gap-2">
            <button class="btn btn-primary" type="submit"><?= $isEditing ? 'Enregistrer' : 'Ajouter le produit' ?></button>
            <a class="btn btn-outline-secondary" href="/admin/produits">Annuler</a>
        </div>
    </div>
</form>