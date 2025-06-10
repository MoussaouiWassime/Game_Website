<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;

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

    public static function findById(int $id): Category
    {

        $stmt = MyPdo::getInstance()->prepare(
            <<<SQL
            SELECT id, description
            FROM category
            WHERE id = :id 
            ORDER BY 1;
        SQL
        );

        $stmt->execute(['id' => $id]);

        $category = $stmt->fetchObject(Category::class);
        if ($category === false) {
            throw new EntityNotFoundException("L'id n'existe pas");
        } else {
            return $category;
        }


    }




}