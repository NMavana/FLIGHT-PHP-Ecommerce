<?php
/** @var array{id: int, nom: string} $category */
/** @var array<int, array{id: int, nom: string, prix: float, note: int, photo: string, categorie_id: int}> $products */
$categoryName = htmlspecialchars((string) $category['nom'], ENT_QUOTES, 'UTF-8');
?>

<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= $categoryName ?></h2>
                    <span>Découvrez notre sélection.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2><?= $categoryName ?></h2>
                    <span><?= count($products) ?> produit(s) dans cette catégorie</span>
                </div>
            </div>
        </div>
        <div class="row">
            <?php if ($products === []): ?>
                <div class="col-lg-12">
                    <p>Aucun produit n’est disponible dans cette catégorie.</p>
                </div>
            <?php endif; ?>

            <?php foreach ($products as $product): ?>
                <?php
                $productName = htmlspecialchars($product['nom'], ENT_QUOTES, 'UTF-8');
                $photoUrl = strpos($product['photo'], 'uploads/') === 0
                    ? '/' . $product['photo']
                    : '/assets/images/' . rawurlencode(basename($product['photo']));
                $rating = max(1, min(5, $product['note']));
                ?>
                <div class="col-lg-4 col-md-6">
                    <div class="item">
                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li><a href="/produit/<?= $product['id'] ?>" aria-label="Voir <?= $productName ?>"><i class="fa fa-eye"></i></a></li>
                                </ul>
                            </div>
                            <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $productName ?>">
                        </div>
                        <div class="down-content">
                            <h4><?= $productName ?></h4>
                            <span>$<?= number_format($product['prix'], 2, '.', '') ?></span>
                            <ul class="stars" aria-label="Note : <?= $rating ?> sur 5">
                                <?php for ($star = 1; $star <= 5; $star++): ?>
                                    <li><i class="fa <?= $star <= $rating ? 'fa-star' : 'fa-star-o' ?>" aria-hidden="true"></i></li>
                                <?php endfor; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>