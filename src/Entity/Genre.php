<?php

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;

class Genre
{
    private int $id;
    private string $description;

    /**
     * Permet d'obtenir l'id du genre .
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Modifie de l'id du genre.
     *
     * @param int $id
     * @return Genre
     */
    public function setId(int $id): Genre
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Permet d'obtenir la description du genre.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Modifie de la description du genre.
     *
     * @param string $description
     * @return Genre
     */
    public function setDescription(string $description): Genre
    {
        $this->description = $description;
        return $this;
    }

    /**
     * Permet d'avoir le Genre.
     *
     * @param int $id
     * @return Category
     */
    public static function findById(int $id): Category
    {

        $stmt = MyPdo::getInstance()->prepare(
            <<<SQL
            SELECT id, description
            FROM genre
            WHERE id = :id 
            ORDER BY 1;
        SQL
        );

        $stmt->execute(['id' => $id]);

        $genre = $stmt->fetchObject(Genre::class);
        if ($genre === false) {
            throw new EntityNotFoundException("L'id n'existe pas");
        } else {
            return $genre;
        }


    }



}
