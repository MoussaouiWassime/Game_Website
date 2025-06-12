<?php

declare(strict_types=1);

namespace Html\Form;

use Entity\Game;
use Entity\Exception\ParameterException;
use Html\AppWebPage;
use Html\StringEscaper;

class GameForm
{
    use StringEscaper;
    private ?Game $game = null;

    public function __construct(?Game $game = null)
    {
        $this->game = $game;
    }

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function getHtmlForm(string $action): string
    {
        $name = $this->escapeString($this->game?->getName() ?? '');
        $releaseYear = $this->game?->getReleaseYear() ?? '';
        $shortDescription = $this->escapeString($this->game?->getShortDescription() ?? '');
        $price = $this->game?->getPrice() ?? '';
        $windows = $this->game?->getWindows() ?? '';
        $linux = $this->game?->getLinux() ?? '';
        $mac = $this->game?->getMac() ?? '';
        $metacritic = $this->game?->getMetacritic() ?? '';
        $developerId = $this->game?->getDeveloperId() ?? '';
        $posterId = $this->game?->getPosterId() ?? '';

        return <<<HTML
        <form action="{$action}" method='post'>
            <ul>
                <li>
                    <input type='hidden' name='id' value='{$this->game?->getId()}'/>
                    <label for='name'>Nom</label>
                    <input type='text' id='name' name='name' value='{$name}' required/>
                </li>
                <li>
                    <label for='releaseYear'>Année de sortie</label>
                    <input type='number' id='releaseYear' name='releaseYear' value='{$releaseYear}' required/>
                </li>
                <li>
                    <label for='shortDescription'>Description courte</label>
                    <textarea id='shortDescription' name='shortDescription' required>{$shortDescription}</textarea>
                </li>
                <li>
                    <label for='price'>Prix</label>
                    <input type='number' id='price' name='price' value='{$price}' required/>
                </li>
                <li>
                    <label for='windows'>Windows</label>
                    <input type='number' id='windows' name='windows' value='{$windows}' required/>
                </li>
                <li>
                    <label for='linux'>Linux</label>
                    <input type='number' id='linux' name='linux' value='{$linux}' required/>
                </li>
                <li>
                    <label for='mac'>Mac</label>
                    <input type='number' id='mac' name='mac' value='{$mac}' required/>
                </li>
                <li>
                    <label for='metacritic'>Metacritic</label>
                    <input type='number' id='metacritic' name='metacritic' value='{$metacritic}'/>
                </li>
                <li>
                    <label for='developerId'>ID du développeur</label>
                    <input type='number' id='developerId' name='developerId' value='{$developerId}' required/>
                </li>
                <li>
                    <label for='posterId'>ID de la poster</label>
                    <input type='number' id='posterId' name='posterId' value='{$posterId}' required/>
                </li>
            </ul>
            <input type='submit' value='Enregistrer' />
        </form>
        HTML;
    }
}
