<?php

declare(strict_types=1);

namespace App\Model;

use PDO;

class CategorieModel
{
    public function __construct(private PDO $database)
    {
    }

    /**
     * @return array<int, array{id: int, nom: string}>
     */
    public function liste_categories(): array
    {
        $statement = $this->database->query('SELECT id, nom FROM categorie ORDER BY id ASC');
        if ($statement === false) {
            throw new \RuntimeException('Unable to load categories.');
        }

        return array_map(
            static fn (array $category): array => [
                'id' => (int) $category['id'],
                'nom' => (string) $category['nom'],
            ],
            $statement->fetchAll(PDO::FETCH_ASSOC)
        );
    }
}