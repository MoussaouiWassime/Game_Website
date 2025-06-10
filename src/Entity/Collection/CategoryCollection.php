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
    /**
     * Retourne un array contenant tout les catégories de la BDD
     * correspondant au jeu fourni en paramètre
     *
     * @param int $gameId id de la Catégorie
     * @return Category[]
     */
    public static function findByGameId(int $gameId)
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
                SELECT id, description
                FROM category c, game_category gc
                WHERE c.id = gc.categoryId
                AND c.gameId = :gameId
                ORDER BY name, releaseYear
            SQL
        );
        $stmt->bindValue(':gameId', $gameId, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS, Category::class);
    }

}