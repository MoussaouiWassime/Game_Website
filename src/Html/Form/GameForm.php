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
}
