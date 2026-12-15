<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\CategorieModel;
use flight\Engine;

class WelcomeController
{
    /** @var Engine */
    private $app;

    /** @var CategorieModel */
    private $categorieModel;

    public function __construct(Engine $app, CategorieModel $categorieModel)
    {
        $this->app = $app;
        $this->categorieModel = $categorieModel;
    }

    public function index(): void
    {
        $this->renderPage('home', [], 'Hexashop - Accueil');
    }

    /**
     * Rend une vue à l'intérieur du layout commun avec header et footer.
     *
     * @param array<string, mixed> $data
     */
    private function renderPage(string $view, array $data = [], string $title = 'Hexashop'): void
    {
        $data['categories'] = $this->categorieModel->liste_categories();

        $this->app->render('partials/header', ['categories' => $data['categories']], 'header');
        $this->app->render('partials/footer', [], 'footer');
        $this->app->render($view, $data, 'contenu');
        $this->app->render('layout', ['titre' => $title]);
    }
}
