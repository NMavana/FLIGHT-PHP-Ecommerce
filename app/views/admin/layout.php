<?php /** @var string $title */ ?>
<?php /** @var string $csrfToken */ ?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars((string) $title, ENT_QUOTES, 'UTF-8') ?> | Hexashop Admin</title>
    <link rel="stylesheet" href="/assets/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/admin/produits">Hexashop Admin</a>
            <div class="navbar-nav">
                <a class="nav-link" href="/admin/produits">Produits</a>
                <a class="nav-link" href="/admin/categories">Catégories</a>
                <a class="nav-link" href="/">Voir la boutique</a>
            </div>
        </div>
    </nav>
    <main class="container py-4">
        <?= $contenu ?? '' ?>
    </main>
</body>
</html>