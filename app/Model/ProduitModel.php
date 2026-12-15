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
     * @return array{id: int, nom: string, prix: float, description: string, note: int, photo: string, categorie_id: int}|null
     */
    public function fiche_produit(int $id): ?array
    {
        $statement = $this->database->prepare(
            'SELECT id, nom, prix, description, note, photo, categorie_id
            FROM produit
            WHERE id = :id
            LIMIT 1'
        );
        if ($statement === false) {
            throw new \RuntimeException('Unable to prepare product lookup.');
        }

        $statement->execute(['id' => $id]);
        $product = $statement->fetch(PDO::FETCH_ASSOC);

        if ($product === false) {
            return null;
        }

        return [
            'id' => (int) $product['id'],
            'nom' => (string) $product['nom'],
            'prix' => (float) $product['prix'],
            'description' => (string) ($product['description'] ?? ''),
            'note' => (int) $product['note'],
            'photo' => (string) $product['photo'],
            'categorie_id' => (int) $product['categorie_id'],
        ];
    }
}