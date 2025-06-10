<?php

namespace Entity;

class Poster {
    private int $id;
    private string $jpeg;

    /**
     * Permet d'obtenir l'id du poster.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Modifie l'id du poster.
     *
     * @param int $id
     * @return Poster
     */
    public function setId(int $id): Poster
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Permet d'obtenir l'image du poster.
     *
     * @return string
     */
    public function getJpeg(): string
    {
        return $this->jpeg;
    }

    /**
     * Modifie l'image du poster.
     *
     * @param string $jpeg
     * @return Poster
     */
    public function setJpeg(string $jpeg): Poster
    {
        $this->jpeg = $jpeg;
        return $this;
    }

}