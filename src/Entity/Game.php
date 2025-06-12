<?php

declare(strict_types=1);

namespace Entity;

use Database\MyPdo;
use Entity\Collection\CategoryCollection;
use Entity\Collection\GenreCollection;
use Entity\Exception\EntityNotFoundException;
use PDO;

class Game
{
    private ?int $id;
    private string $name;
    private int $releaseYear;
    private string $shortDescription;
    private int $price;
    private int $windows;
    private int $linux;
    private int $mac;
    private ?int $metacritic;
    private ?int $developerId;
    private ?int $posterId;

    /**
     * Getter de l'attribut id
     *
     * @return int
     */
    public function getId(): int
    {
        return $this->id;
    }

    /**
     * Setter de l'attribut id
     *
     * @param ?int $id
     */
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    /**
     * Getter de l'attribut name
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Setter de l'attribut name
     *
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    /**
     * Getter de l'attribut ReleaseYear
     *
     * @return int
     */
    public function getReleaseYear(): int
    {
        return $this->releaseYear;
    }

    /**
     * Setter de l'attribut ReleaseYear
     *
     * @param int $releaseYear
     */
    public function setReleaseYear(int $releaseYear): void
    {
        $this->releaseYear = $releaseYear;
    }

    /**
     * Getter de l'attribut shortDescription
     *
     * @return string
     */
    public function getShortDescription(): string
    {
        return $this->shortDescription;
    }

    /**
     * Setter de l'attribut shortDescription
     *
     *
     * @param string $shortDescription
     */
    public function setShortDescription(string $shortDescription): void
    {
        $this->shortDescription = $shortDescription;
    }

    /**
     * Getter de l'attribut price
     *
     * @return int
     */
    public function getPrice(): int
    {
        return $this->price;
    }

    /**
     * Setter de l'attribut price
     *
     * @param int $price
     */
    public function setPrice(int $price): void
    {
        $this->price = $price;
    }

    /**
     * Getter de l'attribut windows
     *
     * @return int
     */
    public function getWindows(): int
    {
        return $this->windows;
    }

    /**
     * Setter de l'attribut windows
     *
     * @param int $windows
     */
    public function setWindows(int $windows): void
    {
        $this->windows = $windows;
    }

    /**
     * Getter de l'attribut linux
     *
     * @return int
     */
    public function getLinux(): int
    {
        return $this->linux;
    }

    /**
     * Setter de l'attribut linux
     *
     * @param int $linux
     */
    public function setLinux(int $linux): void
    {
        $this->linux = $linux;
    }

    /**
     * Getter de l'attribut Mac
     *
     * @return int
     */
    public function getMac(): int
    {
        return $this->mac;
    }

    /**
     * Setter de l'attribut Mac
     *
     * @param int $mac
     */
    public function setMac(int $mac): void
    {
        $this->mac = $mac;
    }

    /**
     * Getter de l'attribut Metacritic
     *
     * @return ?int
     */
    public function getMetacritic(): ?int
    {
        return $this->metacritic;
    }

    /**
     * Setter de l'attribut Metacritic
     *
     * @param ?int $metacritic
     */
    public function setMetacritic(?int $metacritic): void
    {
        $this->metacritic = $metacritic;
    }

    /**
     * Getter de l'attribut developperId
     *
     * @return int
     */
    public function getDeveloperId(): int
    {
        return $this->developerId;
    }

    /**
     * Setter de l'attribut developperId
     *
     * @param int $developerId
     */
    public function setDeveloperId(int $developerId): void
    {
        $this->developerId = $developerId;
    }

    /**
     * Getter de posterId
     *
     * @return ?int
     */
    public function getPosterId(): ?int
    {
        return $this->posterId;
    }

    /**
     * Setter de posterId
     *
     * @param ?int $posterId
     */
    public function setPosterId(?int $posterId): void
    {
        $this->posterId = $posterId;
    }

    /**
     * Permet d'obtenir le jeu correspondant a l'id fourni en paramètre
     *
     * @param int $id id du jeu a trouvé
     * @return Game Jeu correspondant a l'id
     */
    public static function findById(int $id): Game
    {
        $stmt = MyPdo::getInstance()->prepare(
            <<<SQL
            SELECT id, name, releaseYear, shortDescription, price, windows, linux, mac, metacritic, developerId, posterId
            FROM game
            WHERE id = :id ;
        SQL
        );


        $stmt->execute(['id' => $id]);

        $game = $stmt->fetchObject(Game::class);
        if ($game === false) {
            throw new EntityNotFoundException("L'id n'existe pas");
        } else {
            return $game;
        }

    }

    /**
     * Retourne un array contenant tout les genres du jeu
     *
     * @param int $gameId id de la Catégorie
     * @return Genre[]
     */
    public function getGenres(): array
    {
        return GenreCollection::findByGameId($this->id);
    }

    /**
     * Retourne un array contenant tout les genres du jeu
     *
     * @param int $gameId id de la Catégorie
     * @return Category[]
     */
    public function getCategories(): array
    {
        return CategoryCollection::findByGameId($this->id);
    }

    /**
     * Permet de supprimé le jeu qui appelle la méthode dans la base de donnée
     *
     * @return $this
     */
    public function delete(): self
    {
        if ($this->id === null) {
            throw new \LogicException("Impossible de supprimer un jeu sans ID.");
        }

        $stmt = MyPDO::getInstance()->prepare(
            <<<'SQL'
            DELETE FROM game
            WHERE id = :id
        SQL
        );
        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->execute();

        $this->setId(null);

        return $this;
    }

    /**
     * Permet de mettre a jour un jeu dans la base de donnée
     *
     * @return $this
     */
    public function update(): self
    {
        if ($this->id === null) {
            throw new \LogicException("Impossible de sauvegarder un jeu sans ID.");
        }

        $stmt = MyPDO::getInstance()->prepare(<<<'SQL'
            UPDATE game
            SET name = :name, releaseYear = :releaseYear, shortDescription = :shortDescription,
                price = :price, windows = :windows, linux = :linux, mac = :mac,
                metacritic = :metacritic, developerId = :developerId
            WHERE id = :id
        SQL
        );

        $stmt->bindParam(':id', $this->id, PDO::PARAM_INT);
        $stmt->bindParam(':name', $this->name, PDO::PARAM_STR);
        $stmt->bindParam(':releaseYear', $this->releaseYear, PDO::PARAM_INT);
        $stmt->bindParam(':shortDescription', $this->shortDescription, PDO::PARAM_STR);
        $stmt->bindParam(':price', $this->price, PDO::PARAM_INT);
        $stmt->bindParam(':windows', $this->windows, PDO::PARAM_INT);
        $stmt->bindParam(':linux', $this->linux, PDO::PARAM_INT);
        $stmt->bindParam(':mac', $this->mac, PDO::PARAM_INT);
        $stmt->bindParam(':metacritic', $this->metacritic, PDO::PARAM_INT);
        $stmt->bindParam(':developerId', $this->developerId, PDO::PARAM_INT);

        $stmt->execute();

        return $this;
    }

    /**
     * Permet de crée un jeu
     *
     * @param string $name Nom du jeu
     * @param int $releaseYear Date de sortie du jeu
     * @param string $shortDescription Description du jeu
     * @param int $price Prix du jeux en centime
     * @param int $windows Compatibilité Windows
     * @param int $linux Compatibilité Linux
     * @param int $mac Compatibilité Mac
     * @param int|null $metacritic Note du jeu
     * @param int $developerId ID du developpeur
     * @param int|null $id ID du jeu
     * @return self
     */
    public static function create(string $name, int $releaseYear, string $shortDescription, int $price, int $windows, int $linux, int $mac, ?int $metacritic, int $developerId, ?int $posterId = null, ?int $id = null): self
    {
        $game = new self();
        $game->setName($name);
        $game->setReleaseYear($releaseYear);
        $game->setShortDescription($shortDescription);
        $game->setPrice($price);
        $game->setWindows($windows);
        $game->setLinux($linux);
        $game->setMac($mac);
        $game->setMetacritic($metacritic);
        $game->setDeveloperId($developerId);
        $game->setId($id);
        return $game;
    }

    /**
     * Permet d'insérer le jeu qui appelle la méthode dans la base de donnée
     *
     * @return $this
     */
    public function insert(): self
    {
        if ($this->id !== null) {
            throw new \LogicException("Impossible d'insérer un jeu qui a déjà un ID.");
        }

        $stmt = MyPDO::getInstance()->prepare(<<<'SQL'
            INSERT INTO game (name, releaseYear, shortDescription, price, windows, linux, mac, metacritic, developerId)
            VALUES (:name, :releaseYear, :shortDescription, :price, :windows, :linux, :mac, :metacritic, :developerId)
        SQL
        );

        $stmt->bindParam(':name', $this->name, PDO::PARAM_STR);
        $stmt->bindParam(':releaseYear', $this->releaseYear, PDO::PARAM_INT);
        $stmt->bindParam(':shortDescription', $this->shortDescription, PDO::PARAM_STR);
        $stmt->bindParam(':price', $this->price, PDO::PARAM_INT);
        $stmt->bindParam(':windows', $this->windows, PDO::PARAM_INT);
        $stmt->bindParam(':linux', $this->linux, PDO::PARAM_INT);
        $stmt->bindParam(':mac', $this->mac, PDO::PARAM_INT);
        $stmt->bindParam(':metacritic', $this->metacritic, PDO::PARAM_INT);
        $stmt->bindParam(':developerId', $this->developerId, PDO::PARAM_INT);

        $stmt->execute();

        $this->id = (int)MyPDO::getInstance()->lastInsertId();

        return $this;
    }

    /**
     * Permet de sauvegarder le jeu uqi appelle la méthode dans la base de donnée, soit en le mettant a jour, soit en l'insérant
     *
     * @return $this
     */
    public function save(): self
    {
        if ($this->id === null) {
            return $this->insert();
        } else {
            return $this->update();
        }
    }
}