<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\CategorieModel;
use App\Model\ProduitModel;
use App\Utils\PhotoUploadService;
use flight\Engine;
use Throwable;

class AdminController
{
    private Engine $app;
    private CategorieModel $categories;
    private ProduitModel $products;
    private PhotoUploadService $photos;

    public function __construct(Engine $app, CategorieModel $categories, ProduitModel $products)
    {
        $this->app = $app;
        $this->categories = $categories;
        $this->products = $products;
        $this->photos = new PhotoUploadService(dirname(__DIR__, 2) . '/public/uploads');
    }

    public function index(): void
    {
        $this->app->redirect('/admin/produits');
    }

    public function productList(): void
    {
        $this->renderAdmin('products/list', [
            'products' => $this->products->listePourAdmin(),
            'message' => $this->messageFromQuery(),
        ], 'Produits');
    }

    public function productNew(): void
    {
        $this->renderProductForm([
            'id' => 0,
            'nom' => '',
            'prix' => '',
            'description' => '',
            'note' => 5,
            'categorie_id' => 0,
            'photos' => [],
        ], [], [], '/admin/produits/ajout');
    }

    public function productCreate(): void
    {
        $this->requireCsrf();
        $product = $this->productInput();
        $errors = $this->validateProduct($product);
        $upload = $this->photos->process($this->uploadedPhotos(), 2);
        $errors = array_merge($errors, $upload['errors']);

        if ($errors !== []) {
            $this->photos->removeFiles($upload['uploaded']);
            $this->renderProductForm(array_merge($product, ['id' => 0, 'photos' => []]), $errors, [], '/admin/produits/ajout');
            return;
        }

        try {
            $this->products->createForAdmin($product, $upload['photos']);
            $this->app->redirect('/admin/produits?message=product-created');
        } catch (Throwable $error) {
            $this->photos->removeFiles($upload['uploaded']);
            $this->renderProductForm(
                array_merge($product, ['id' => 0, 'photos' => []]),
                ['Le produit n’a pas pu être enregistré.'],
                [],
                '/admin/produits/ajout'
            );
        }
    }

    public function productEdit(string $productId): void
    {
        $product = $this->products->findForAdmin((int) $productId);
        if ($product === null) {
            $this->app->notFound();
            return;
        }

        $this->renderProductForm($product, [], [], '/admin/produits/' . $product['id'] . '/modifier');
    }

    public function productUpdate(string $productId): void
    {
        $this->requireCsrf();
        $id = (int) $productId;
        $existing = $this->products->findForAdmin($id);
        if ($existing === null) {
            $this->app->notFound();
            return;
        }

        $product = $this->productInput();
        $errors = $this->validateProduct($product);
        $requestedRemoval = $_POST['remove_photos'] ?? [];
        $requestedRemoval = is_array($requestedRemoval)
            ? array_values(array_filter($requestedRemoval, 'is_string'))
            : [];
        $removedPhotos = array_values(array_intersect($existing['photos'], $requestedRemoval));
        $retainedPhotos = array_values(array_diff($existing['photos'], $removedPhotos));
        $upload = $this->photos->process($this->uploadedPhotos(), 2, $retainedPhotos);
        $errors = array_merge($errors, $upload['errors']);
        $action = '/admin/produits/' . $id . '/modifier';

        if ($errors !== []) {
            $this->photos->removeFiles($upload['uploaded']);
            $formProduct = array_merge($existing, $product, ['photos' => $existing['photos']]);
            $this->renderProductForm($formProduct, $errors, $removedPhotos, $action);
            return;
        }

        try {
            if (!$this->products->updateForAdmin($id, $product, $upload['photos'])) {
                $this->photos->removeFiles($upload['uploaded']);
                $this->app->notFound();
                return;
            }
            $this->photos->removeFiles($removedPhotos);
            $this->app->redirect('/admin/produits?message=product-updated');
        } catch (Throwable $error) {
            $this->photos->removeFiles($upload['uploaded']);
            $formProduct = array_merge($existing, $product, ['photos' => $existing['photos']]);
            $this->renderProductForm($formProduct, ['Le produit n’a pas pu être modifié.'], [], $action);
        }
    }

    public function productDelete(string $productId): void
    {
        $this->requireCsrf();
        $deletedPhotos = $this->products->deleteForAdmin((int) $productId);
        if ($deletedPhotos === null) {
            $this->app->notFound();
            return;
        }

        $this->photos->removeFiles($deletedPhotos);
        $this->app->redirect('/admin/produits?message=product-deleted');
    }

    public function categoryList(): void
    {
        $this->renderAdmin('categories/list', [
            'categories' => $this->categories->listePourAdmin(),
            'message' => $this->messageFromQuery(),
        ], 'Catégories');
    }

    public function categoryNew(): void
    {
        $this->renderCategoryForm(['id' => 0, 'nom' => ''], [], '/admin/categories/ajout');
    }

    public function categoryCreate(): void
    {
        $this->requireCsrf();
        $category = $this->categoryInput();
        $errors = $this->validateCategory($category['nom']);

        if ($errors !== []) {
            $this->renderCategoryForm($category, $errors, '/admin/categories/ajout');
            return;
        }

        try {
            $this->categories->create($category['nom']);
            $this->app->redirect('/admin/categories?message=category-created');
        } catch (Throwable $error) {
            $this->renderCategoryForm($category, ['Cette catégorie existe déjà ou ne peut pas être enregistrée.'], '/admin/categories/ajout');
        }
    }

    public function categoryEdit(string $categoryId): void
    {
        $category = $this->categories->findById((int) $categoryId);
        if ($category === null) {
            $this->app->notFound();
            return;
        }

        $this->renderCategoryForm($category, [], '/admin/categories/' . $category['id'] . '/modifier');
    }

    public function categoryUpdate(string $categoryId): void
    {
        $this->requireCsrf();
        $id = (int) $categoryId;
        if ($this->categories->findById($id) === null) {
            $this->app->notFound();
            return;
        }

        $category = $this->categoryInput();
        $category['id'] = $id;
        $errors = $this->validateCategory($category['nom'], $id);
        if ($errors !== []) {
            $this->renderCategoryForm($category, $errors, '/admin/categories/' . $id . '/modifier');
            return;
        }

        try {
            $this->categories->update($id, $category['nom']);
            $this->app->redirect('/admin/categories?message=category-updated');
        } catch (Throwable $error) {
            $this->renderCategoryForm($category, ['Cette catégorie existe déjà ou ne peut pas être modifiée.'], '/admin/categories/' . $id . '/modifier');
        }
    }

    public function categoryDelete(string $categoryId): void
    {
        $this->requireCsrf();
        $id = (int) $categoryId;
        if ($this->categories->findById($id) === null) {
            $this->app->notFound();
            return;
        }

        $deleted = $this->categories->delete($id);
        $message = $deleted ? 'category-deleted' : 'category-in-use';
        $this->app->redirect('/admin/categories?message=' . $message);
    }

    /**
     * @param array<string, mixed> $product
     * @param array<int, string> $errors
     * @param array<int, string> $removedPhotos
     */
    private function renderProductForm(array $product, array $errors, array $removedPhotos, string $action): void
    {
        $this->renderAdmin('products/form', [
            'product' => $product,
            'categories' => $this->categories->liste_categories(),
            'errors' => $errors,
            'removedPhotos' => $removedPhotos,
            'action' => $action,
        ], isset($product['id']) && (int) $product['id'] > 0 ? 'Modifier le produit' : 'Ajouter un produit');
    }

    /**
     * @param array<string, mixed> $category
     * @param array<int, string> $errors
     */
    private function renderCategoryForm(array $category, array $errors, string $action): void
    {
        $this->renderAdmin('categories/form', [
            'category' => $category,
            'errors' => $errors,
            'action' => $action,
        ], isset($category['id']) && (int) $category['id'] > 0 ? 'Modifier la catégorie' : 'Ajouter une catégorie');
    }

    /** @param array<string, mixed> $data */
    private function renderAdmin(string $view, array $data, string $title): void
    {
        $csrfToken = $this->csrfToken();
        $data['csrfToken'] = $csrfToken;
        $this->app->render('admin/' . $view, $data, 'contenu');
        $this->app->render('admin/layout', [
            'title' => $title,
            'csrfToken' => $csrfToken,
        ]);
    }

    /** @return array{nom: string, prix: float, description: string, note: int, categorie_id: int} */
    private function productInput(): array
    {
        $note = filter_var($_POST['note'] ?? null, FILTER_VALIDATE_INT);
        $categoryId = filter_var($_POST['categorie_id'] ?? null, FILTER_VALIDATE_INT);
        $price = $_POST['prix'] ?? '';

        return [
            'nom' => $this->postString('nom'),
            'prix' => is_numeric($price) ? (float) $price : 0.0,
            'description' => $this->postString('description'),
            'note' => $note === false || $note === null ? 0 : $note,
            'categorie_id' => $categoryId === false || $categoryId === null ? 0 : $categoryId,
        ];
    }

    /** @param array{nom: string, prix: float, description: string, note: int, categorie_id: int} $product
     *  @return array<int, string>
     */
    private function validateProduct(array $product): array
    {
        $errors = [];
        if ($product['nom'] === '' || strlen($product['nom']) > 120) {
            $errors[] = 'Le nom est obligatoire et limité à 120 caractères.';
        }
        if (!is_numeric($_POST['prix'] ?? null) || $product['prix'] <= 0) {
            $errors[] = 'Le prix doit être numérique et supérieur à zéro.';
        }
        if ($product['note'] < 1 || $product['note'] > 5) {
            $errors[] = 'La note doit être comprise entre 1 et 5.';
        }
        if ($this->categories->findById($product['categorie_id']) === null) {
            $errors[] = 'Choisissez une catégorie existante.';
        }

        return $errors;
    }

    /** @return array{nom: string} */
    private function categoryInput(): array
    {
        return ['nom' => $this->postString('nom')];
    }

    /** @return array<int, string> */
    private function validateCategory(string $name, ?int $exceptId = null): array
    {
        $errors = [];
        if ($name === '' || strlen($name) > 80) {
            $errors[] = 'Le nom est obligatoire et limité à 80 caractères.';
        } elseif ($this->categories->nameExists($name, $exceptId)) {
            $errors[] = 'Une catégorie porte déjà ce nom.';
        }

        return $errors;
    }

    private function postString(string $key): string
    {
        $value = $_POST[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    /** @return array<string, mixed>|null */
    private function uploadedPhotos(): ?array
    {
        $upload = $_FILES['photos'] ?? null;

        return is_array($upload) ? $upload : null;
    }

    private function csrfToken(): string
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
        if (!isset($_SESSION['admin_csrf'])) {
            $_SESSION['admin_csrf'] = bin2hex(random_bytes(32));
        }

        return (string) $_SESSION['admin_csrf'];
    }

    private function requireCsrf(): void
    {
        $provided = $_POST['_csrf'] ?? '';
        if (!is_string($provided) || !hash_equals($this->csrfToken(), $provided)) {
            $this->app->halt(403, 'Jeton de sécurité invalide.');
        }
    }

    private function messageFromQuery(): ?string
    {
        $messages = [
            'product-created' => 'Produit ajouté.',
            'product-updated' => 'Produit modifié.',
            'product-deleted' => 'Produit supprimé.',
            'category-created' => 'Catégorie ajoutée.',
            'category-updated' => 'Catégorie modifiée.',
            'category-deleted' => 'Catégorie supprimée.',
            'category-in-use' => 'Cette catégorie contient des produits et ne peut pas être supprimée.',
        ];
        $key = $_GET['message'] ?? '';

        return is_string($key) ? ($messages[$key] ?? null) : null;
    }
}