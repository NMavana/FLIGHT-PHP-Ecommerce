<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\CategorieModel;
use App\Model\ProduitModel;
use flight\Engine;

class WelcomeController
{
    /** @var Engine */
    private $app;

    /** @var CategorieModel */
    private $categorieModel;

    /** @var ProduitModel */
    private $produitModel;

    public function __construct(Engine $app, CategorieModel $categorieModel, ProduitModel $produitModel)
    {
        $this->app = $app;
        $this->categorieModel = $categorieModel;
        $this->produitModel = $produitModel;
    }

    public function index(): void
    {
        $this->renderPage('home', [], 'Hexashop - Accueil');
    }

    public function category(string $categoryId): void
    {
        $category = $this->categorieModel->findById((int) $categoryId);
        if ($category === null) {
            $this->app->notFound();
            return;
        }

        $this->renderPage(
            'products',
            [
                'category' => $category,
                'products' => $this->produitModel->produits_par_categorie($category['id']),
            ],
            'Hexashop - ' . $category['nom']
        );
    }

    public function product(string $productId): void
    {
        $produit = $this->produitModel->fiche_produit((int) $productId);
        if ($produit === null) {
            $this->app->notFound();
            return;
        }

        $this->renderPage(
            'fiche',
            ['produit' => $produit],
            'Hexashop - ' . $produit['nom']
        );
    }

    /**
     * Rend une vue à l'intérieur du layout commun avec header et footer.
     *
     * @param array<string, mixed> $data
     */
    private function renderPage(string $view, array $data = [], string $title = 'Hexashop'): void
    {
        $data['categories'] = $this->categorieModel->liste_categories();
        $data['cspNonce'] = (string) $this->app->get('csp_nonce');

        $this->app->render('partials/header', ['categories' => $data['categories']], 'header');
        $this->app->render('partials/footer', [], 'footer');
        $this->app->render($view, $data, 'contenu');
        $this->app->render('layout', ['titre' => $title]);
    }
}
