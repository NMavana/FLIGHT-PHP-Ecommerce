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

    /**
     * @return array{id: int, nom: string}|null
     */
    public function findById(int $id): ?array
    {
        $statement = $this->database->prepare('SELECT id, nom FROM categorie WHERE id = :id');
        if ($statement === false) {
            throw new \RuntimeException('Unable to prepare category lookup.');
        }

        $statement->execute(['id' => $id]);
        $category = $statement->fetch(PDO::FETCH_ASSOC);
        if ($category === false) {
            return null;
        }

        return [
            'id' => (int) $category['id'],
            'nom' => (string) $category['nom'],
        ];
    }

    /**
     * @return array<int, array{id: int, nom: string, produits: int}>
     */
    public function listePourAdmin(): array
    {
        $statement = $this->database->query(
            'SELECT c.id, c.nom, COUNT(p.id) AS produits
            FROM categorie c
            LEFT JOIN produit p ON p.categorie_id = c.id
            GROUP BY c.id, c.nom
            ORDER BY c.id ASC'
        );
        if ($statement === false) {
            throw new \RuntimeException('Unable to load categories.');
        }

        return array_map(
            static fn (array $category): array => [
                'id' => (int) $category['id'],
                'nom' => (string) $category['nom'],
                'produits' => (int) $category['produits'],
            ],
            $statement->fetchAll(PDO::FETCH_ASSOC)
        );
    }

    public function create(string $name): void
    {
        $statement = $this->database->prepare('INSERT INTO categorie (nom) VALUES (:nom)');
        if ($statement === false || !$statement->execute(['nom' => $name])) {
            throw new \RuntimeException('Unable to create category.');
        }
    }

    public function update(int $id, string $name): bool
    {
        $statement = $this->database->prepare('UPDATE categorie SET nom = :nom WHERE id = :id');
        if ($statement === false || !$statement->execute(['nom' => $name, 'id' => $id])) {
            throw new \RuntimeException('Unable to update category.');
        }

        return $statement->rowCount() > 0 || $this->findById($id) !== null;
    }

    public function hasProducts(int $id): bool
    {
        $statement = $this->database->prepare('SELECT 1 FROM produit WHERE categorie_id = :id LIMIT 1');
        if ($statement === false) {
            throw new \RuntimeException('Unable to check category usage.');
        }

        $statement->execute(['id' => $id]);

        return $statement->fetchColumn() !== false;
    }

    public function nameExists(string $name, ?int $exceptId = null): bool
    {
        $sql = 'SELECT 1 FROM categorie WHERE nom = :nom COLLATE NOCASE';
        $parameters = ['nom' => $name];
        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $parameters['id'] = $exceptId;
        }
        $statement = $this->database->prepare($sql . ' LIMIT 1');
        if ($statement === false) {
            throw new \RuntimeException('Unable to check category name.');
        }
        $statement->execute($parameters);

        return $statement->fetchColumn() !== false;
    }

    public function delete(int $id): bool
    {
        if ($this->hasProducts($id)) {
            return false;
        }

        $statement = $this->database->prepare('DELETE FROM categorie WHERE id = :id');
        if ($statement === false || !$statement->execute(['id' => $id])) {
            throw new \RuntimeException('Unable to delete category.');
        }

        return $statement->rowCount() > 0;
    }
}