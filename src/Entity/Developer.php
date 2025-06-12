<?php

namespace Entity;

use Database\MyPdo;
use Entity\Exception\EntityNotFoundException;

class Developer {
    private int $id;
    private string $name;

    /**
     * Permet d'obtenir l'id du Developer.
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Modifie l'id du Developer.
     *
     * @param int $id
     * @return Developer
     */
    public function setId(int $id): Developer
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Permet d'obtenir le nom du Developer.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Modifie le nom du Developer.
     *
     * @param string $name
     * @return Developer
     */
    public function setName(string $name): Developer
    {
        $this->name = $name;
        return $this;
    }

    public static function findById(int $id) : Developer
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<SQL
            SELECT id, name
            FROM developer
            WHERE id = :id;
        SQL
        );

        $stmt->execute(['id' => $id]);

        $dev = $stmt->fetchObject(Developer::class);

        if ($dev === false) {
            throw new EntityNotFoundException("L'id n'existe pas");
        } else {
            return $dev;
        }
    }


}