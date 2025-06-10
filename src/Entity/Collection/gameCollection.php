<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Game;
use PDO;

class gameCollection
{
    /**
     * Retourne un array contenant tout les jeux de la BDD
     * ayant pour catégorie la catégorie fourni en paramètre
     *
     * @param int $genreId id de la Catégorie
     * @return Game[]
     */
    public static function findByCategoryId(int $categoryId)
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
                SELECT id, name, releaseYear, shortDescription, price, windows, linux, mac, metacritic, developerId, posterId
                FROM game ga, game_category gc
                WHERE ga.id = gc.gameId
                AND gc.categoryId = :categoryId
                ORDER BY name, releaseYear
            SQL
        );
        $stmt->bindValue(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS, Game::class);
    }
}