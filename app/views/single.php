<?php
/** @var array{id: int, nom: string, prix: float, description: string, note: int, photo: string, categorie_id: int, photos: array<int, string>} $product */
$productName = htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8');
$rating = max(1, min(5, $product['note']));
?>
<section class="section" id="product">
    <div class="container">
        <div class="row">
            <div class="col-lg-7">
                <div class="row g-3">
                    <?php foreach ($product['photos'] as $photo): ?>
                        <?php
                        $photoUrl = strpos($photo, 'uploads/') === 0
                            ? '/' . $photo
                            : '/assets/images/' . rawurlencode(basename($photo));
                        ?>
                        <div class="col-md-6">
                            <img class="img-fluid" src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $productName ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <h1 class="h2"><?= $productName ?></h1>
                <p class="h4">$<?= number_format($product['prix'], 2, '.', '') ?></p>
                <ul class="stars" aria-label="Note : <?= $rating ?> sur 5">
                    <?php for ($star = 1; $star <= 5; $star++): ?>
                        <li><i class="fa <?= $star <= $rating ? 'fa-star' : 'fa-star-o' ?>" aria-hidden="true"></i></li>
                    <?php endfor; ?>
                </ul>
                <p><?= nl2br(htmlspecialchars($product['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                <a class="btn btn-outline-secondary" href="/categorie/<?= $product['categorie_id'] ?>">Retour à la catégorie</a>
            </div>
        </div>
    </div>
</section>