<?php

namespace Entity\Collection;

use Database\MyPdo;
use Entity\Genre;
use PDO;

class GenreCollection {
    /**
     * Retourne l'ensemble des Genres.
     *
     * @return array
     */
    public function findAll(): array
    {
        $query = MyPdo::getInstance()->prepare(
            <<<'SQL'
                SELECT id, description
                FROM genre
                ORDER BY description
            SQL
        );
        $query->execute();
        $lignes = $query->fetchAll(PDO::FETCH_CLASS, Genre::class);
        return $lignes;
    }

    /**
     * Retourne un array contenant tout les genres de la BDD
     * correspondant au jeu fourni en paramètre
     *
     * @param int $gameId id du Genre
     * @return Genre[]
     */
    public static function findByGameId(int $gameId)
    {
        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
                SELECT id, description
                FROM genre g, game_genre gg
                WHERE g.id = gg.genreId
                AND c.gameId = :gameId
                ORDER BY name, releaseYear
            SQL
        );
        $stmt->bindValue(':gameId', $gameId, PDO::PARAM_INT);
        $stmt -> execute();
        return $stmt -> fetchAll(PDO::FETCH_CLASS, Genre::class);
    }
}