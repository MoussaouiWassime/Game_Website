<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;

class Category
{
    private int $id;
    private string $description;

    /**
     * Getter de l'atttribut id
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Setter de l'atttribut id
     *
     * @param int $id
     */
    public function setId(int $id): void
    {
        $this->id = $id;
    }

    /**
     * Getter de l'atttribut description
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Setter de l'atttribut description
     *
     * @param string $description
     */
    public function setDescription(string $description): void
    {
        $this->description = $description;
    }


}