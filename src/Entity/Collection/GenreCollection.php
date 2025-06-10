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
}