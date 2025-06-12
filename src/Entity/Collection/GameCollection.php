<?php

declare(strict_types=1);

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Game;
use PDO;
use PhpParser\Node\Expr\Array_;

class GameCollection
{
    /**
     * Retourne un array contenant tout les jeux de la BDD
     * ayant pour catégorie la catégorie fourni en paramètre
     *
     * @param int $categoryId id de la Catégorie
     * @return Game[]
     */
    public static function findByCategoryId(int $categoryId, string $tri = 'name'): array
    {
        $stmt = MyPDO::getInstance()->prepare(<<<SQL
                    SELECT id, name, releaseYear, shortDescription, price, windows, linux, mac, metacritic, developerId, posterId
                    FROM game ga
                    JOIN game_category gc ON ga.id = gc.gameId
                    WHERE gc.categoryId = :categoryId
                    ORDER BY $tri
                SQL);
        $stmt->bindValue(':categoryId', $categoryId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_CLASS, Game::class);
    }

    /**
     * Retourne un array contenant tout les jeux de la BDD
     * ayant pour catégorie la catégorie fourni en paramètre
     *
     * @param int $genreId id de la Catégorie
     * @return Game[]
     */
    public static function findByGenreId(int $genreId, string $tri = 'name'): array
    {
        $stmt = MyPDO::getInstance()->prepare(<<<SQL
                    SELECT id, name, releaseYear, shortDescription, price, windows, linux, mac, metacritic, developerId, posterId
                    FROM game ga
                    JOIN game_genre gg ON ga.id = gg.gameId
                    WHERE gg.genreId = :genreId
                    ORDER BY $tri
                SQL);
        $stmt->bindValue(':genreId', $genreId, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_CLASS, Game::class);
    }

}
