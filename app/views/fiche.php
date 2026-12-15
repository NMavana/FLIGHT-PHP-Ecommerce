<?php
/** @var array{id: int, nom: string, prix: float, description: string, note: int, photo: string, categorie_id: int, photos: array<int, string>} $produit */
/** @var string $cspNonce */
$productName = htmlspecialchars($produit['nom'], ENT_QUOTES, 'UTF-8');
$productDescription = htmlspecialchars($produit['description'], ENT_QUOTES, 'UTF-8');
$rating = max(0, min(5, $produit['note']));
$unitPrice = (float) $produit['prix'];
?>
    <!-- ***** Main Banner Area Start ***** -->
    <div class="page-heading" id="top">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="inner-content">
                        <h2><?= $productName ?></h2>
                        <span>Fiche produit</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- ***** Main Banner Area End ***** -->

    <!-- ***** Product Area Starts ***** -->
    <section class="section" id="product">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="left-images">
                        <?php foreach ($produit['photos'] as $photo): ?>
                            <?php
                            $photoUrl = strpos($photo, 'uploads/') === 0
                                ? '/' . $photo
                                : '/assets/images/' . rawurlencode(basename($photo));
                            ?>
                            <img src="<?= htmlspecialchars($photoUrl, ENT_QUOTES, 'UTF-8') ?>" alt="<?= $productName ?>">
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="right-content">
                        <h4><?= $productName ?></h4>
                        <span class="price">$<?= number_format($unitPrice, 2, '.', '') ?></span>
                        <ul class="stars" aria-label="Note : <?= $rating ?> sur 5">
                            <?php for ($star = 1; $star <= 5; $star++): ?>
                                <li><i class="fa <?= $star <= $rating ? 'fa-star' : 'fa-star-o' ?>" aria-hidden="true"></i></li>
                            <?php endfor; ?>
                        </ul>
                        <span><?= $productDescription !== '' ? $productDescription : 'Aucune description disponible.' ?></span>
                        <div class="quantity-content">
                            <div class="left-content">
                                <h6>No. of Orders</h6>
                            </div>
                            <div class="right-content">
                                <div class="quantity buttons_added">
                                    <input type="button" value="-" class="minus"><input type="number" step="1" min="1" max="" name="quantity" value="1" title="Qty" class="input-text qty text" size="4" pattern="" inputmode=""><input type="button" value="+" class="plus">
                                </div>
                            </div>
                        </div>
                        <div class="total">
                            <h4 id="product-total" data-unit-price="<?= htmlspecialchars(number_format($unitPrice, 2, '.', ''), ENT_QUOTES, 'UTF-8') ?>">
                                Total: $<?= number_format($unitPrice, 2, '.', '') ?>
                            </h4>
                            <div class="main-border-button"><a href="#">Add To Cart</a></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- ***** Product Area Ends ***** -->

    <script nonce="<?= htmlspecialchars($cspNonce, ENT_QUOTES, 'UTF-8') ?>">
        (function () {
            var qtyInput = document.querySelector('#product input[name="quantity"]');
            var totalEl = document.getElementById('product-total');
            var minusBtn = document.querySelector('#product .minus');
            var plusBtn = document.querySelector('#product .plus');
            if (!qtyInput || !totalEl) {
                return;
            }
            var unitPrice = parseFloat(totalEl.getAttribute('data-unit-price') || '0');
            function updateTotal() {
                var qty = parseInt(qtyInput.value, 10);
                if (isNaN(qty) || qty < 1) {
                    qty = 1;
                    qtyInput.value = '1';
                }
                totalEl.textContent = 'Total: $' + (unitPrice * qty).toFixed(2);
            }
            qtyInput.addEventListener('change', updateTotal);
            qtyInput.addEventListener('input', updateTotal);
            if (minusBtn) {
                minusBtn.addEventListener('click', function () {
                    var qty = parseInt(qtyInput.value, 10) || 1;
                    if (qty > 1) {
                        qtyInput.value = String(qty - 1);
                        updateTotal();
                    }
                });
            }
            if (plusBtn) {
                plusBtn.addEventListener('click', function () {
                    var qty = parseInt(qtyInput.value, 10) || 1;
                    qtyInput.value = String(qty + 1);
                    updateTotal();
                });
            }
        })();
    </script>
