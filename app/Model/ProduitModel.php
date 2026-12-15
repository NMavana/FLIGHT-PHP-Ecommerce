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
}