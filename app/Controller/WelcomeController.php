<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\WelcomeModel;
use flight\Engine;

class WelcomeController
{
    /** @var Engine */
    private $app;

    /** @var WelcomeModel */
    private $welcomeModel;

    public function __construct(Engine $app, WelcomeModel $welcomeModel)
    {
        $this->app = $app;
        $this->welcomeModel = $welcomeModel;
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
        $categories = $data['categories'] ?? [];

        $this->app->render('partials/header', ['categories' => $categories], 'header');
        $this->app->render('partials/footer', [], 'footer');
        $this->app->render($view, $data, 'contenu');
        $this->app->render('layout', ['titre' => $title]);
    }
}
