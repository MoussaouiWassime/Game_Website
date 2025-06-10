<?php

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Category;
use PDO;

class CategoryCollection {
    /**
     * Retourne l'ensemble des Catégories.
     *
     * @return array
     */
    public function findAll(): array
    {
        $query = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, description
                FROM category
                ORDER BY description
            SQL
        );

        $query->execute();

        $lignes = $query->fetchAll(PDO::FETCH_CLASS, Category::class);

        return $lignes;
    }

}