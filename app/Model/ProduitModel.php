<?php

declare(strict_types=1);

namespace App\Model;

use PDO;

class ProduitModel
{
    public function __construct(private PDO $database)
    {
    }

    /**
     * @return array<int, array{id: int, nom: string, prix: float, note: int, photo: string, categorie_id: int}>
     */
    public function produits_par_categorie(int $categoryId): array
    {
        $statement = $this->database->prepare(
            'SELECT id, nom, prix, note, photo, categorie_id
            FROM produit
            WHERE categorie_id = :category_id
            ORDER BY id ASC'
        );
        if ($statement === false) {
            throw new \RuntimeException('Unable to prepare product lookup.');
        }

        $statement->execute(['category_id' => $categoryId]);

        return array_map(
            static fn (array $product): array => [
                'id' => (int) $product['id'],
                'nom' => (string) $product['nom'],
                'prix' => (float) $product['prix'],
                'note' => (int) $product['note'],
                'photo' => (string) $product['photo'],
                'categorie_id' => (int) $product['categorie_id'],
            ],
            $statement->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    /**
     * @return array<int, array{id: int, nom: string, prix: float, categorie_nom: string, photo: string}>
     */
    public function listePourAdmin(): array
    {
        $statement = $this->database->query(
            'SELECT p.id, p.nom, p.prix, p.photo, c.nom AS categorie_nom
            FROM produit p
            INNER JOIN categorie c ON c.id = p.categorie_id
            ORDER BY p.id DESC'
        );
        if ($statement === false) {
            throw new \RuntimeException('Unable to load products.');
        }

        return array_map(
            static fn (array $product): array => [
                'id' => (int) $product['id'],
                'nom' => (string) $product['nom'],
                'prix' => (float) $product['prix'],
                'categorie_nom' => (string) $product['categorie_nom'],
                'photo' => (string) $product['photo'],
            ],
            $statement->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    /**
     * @return array{id: int, nom: string, prix: float, description: string, note: int, photo: string, categorie_id: int, photos: array<int, string>}|null
     */
    public function findForAdmin(int $id): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, nom, prix, description, note, photo, categorie_id
            FROM produit WHERE id = :id'
        );
        if ($statement === false) {
            throw new \RuntimeException('Unable to prepare product lookup.');
        }

        $statement->execute(['id' => $id]);
        $product = $statement->fetch(PDO::FETCH_ASSOC);
        if ($product === false) {
            return null;
        }

        $photos = [(string) $product['photo']];
        $photoStatement = $this->database->prepare(
            'SELECT fichier FROM produit_photo WHERE produit_id = :id ORDER BY id ASC'
        );
        if ($photoStatement === false) {
            throw new \RuntimeException('Unable to prepare product photo lookup.');
        }
        $photoStatement->execute(['id' => $id]);
        foreach ($photoStatement->fetchAll(PDO::FETCH_COLUMN) as $photo) {
            $photos[] = (string) $photo;
        }

        return [
            'id' => (int) $product['id'],
            'nom' => (string) $product['nom'],
            'prix' => (float) $product['prix'],
            'description' => (string) $product['description'],
            'note' => (int) $product['note'],
            'photo' => (string) $product['photo'],
            'categorie_id' => (int) $product['categorie_id'],
            'photos' => $photos,
        ];
    }

    /**
     * @param array{nom: string, prix: float, description: string, note: int, categorie_id: int} $product
     * @param array<int, string> $photos
     */
    public function createForAdmin(array $product, array $photos): int
    {
        $this->database->beginTransaction();
        try {
            $statement = $this->database->prepare(
                'INSERT INTO produit (nom, prix, description, note, photo, categorie_id)
                VALUES (:nom, :prix, :description, :note, :photo, :categorie_id)'
            );
            if ($statement === false) {
                throw new \RuntimeException('Unable to prepare product creation.');
            }
            $statement->execute([
                'nom' => $product['nom'],
                'prix' => $product['prix'],
                'description' => $product['description'],
                'note' => $product['note'],
                'photo' => $photos[0],
                'categorie_id' => $product['categorie_id'],
            ]);
            $id = (int) $this->database->lastInsertId();
            $this->insertAdditionalPhotos($id, array_slice($photos, 1));
            $this->database->commit();

            return $id;
        } catch (\Throwable $error) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }
            throw $error;
        }
    }

    /**
     * @param array{nom: string, prix: float, description: string, note: int, categorie_id: int} $product
     * @param array<int, string> $photos
     */
    public function updateForAdmin(int $id, array $product, array $photos): bool
    {
        $this->database->beginTransaction();
        try {
            $statement = $this->database->prepare(
                'UPDATE produit
                SET nom = :nom, prix = :prix, description = :description,
                    note = :note, photo = :photo, categorie_id = :categorie_id
                WHERE id = :id'
            );
            if ($statement === false) {
                throw new \RuntimeException('Unable to prepare product update.');
            }
            $statement->execute([
                'nom' => $product['nom'],
                'prix' => $product['prix'],
                'description' => $product['description'],
                'note' => $product['note'],
                'photo' => $photos[0],
                'categorie_id' => $product['categorie_id'],
                'id' => $id,
            ]);

            if ($statement->rowCount() === 0 && $this->findForAdmin($id) === null) {
                $this->database->rollBack();
                return false;
            }

            $deletePhotos = $this->database->prepare('DELETE FROM produit_photo WHERE produit_id = :id');
            if ($deletePhotos === false) {
                throw new \RuntimeException('Unable to prepare product photo replacement.');
            }
            $deletePhotos->execute(['id' => $id]);
            $this->insertAdditionalPhotos($id, array_slice($photos, 1));
            $this->database->commit();

            return true;
        } catch (\Throwable $error) {
            if ($this->database->inTransaction()) {
                $this->database->rollBack();
            }
            throw $error;
        }
    }

    /**
     * @return array<int, string>|null
     */
    public function deleteForAdmin(int $id): ?array
    {
        $product = $this->findForAdmin($id);
        if ($product === null) {
            return null;
        }

        $statement = $this->database->prepare('DELETE FROM produit WHERE id = :id');
        if ($statement === false || !$statement->execute(['id' => $id])) {
            throw new \RuntimeException('Unable to delete product.');
        }

        return $product['photos'];
    }

    /** @param array<int, string> $photos */
    private function insertAdditionalPhotos(int $productId, array $photos): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO produit_photo (produit_id, fichier) VALUES (:produit_id, :fichier)'
        );
        if ($statement === false) {
            throw new \RuntimeException('Unable to prepare product photo insert.');
        }

        foreach ($photos as $photo) {
            $statement->execute(['produit_id' => $productId, 'fichier' => $photo]);
        }
    }

    /**
     * @return array{id: int, nom: string, prix: float, description: string, note: int, photo: string, categorie_id: int, photos: array<int, string>}|null
     */
    public function fiche_produit(int $id): ?array
    {
        return $this->findForAdmin($id);
    }
}