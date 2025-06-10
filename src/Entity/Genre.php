<?php

namespace Entity;

class Genre {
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

}