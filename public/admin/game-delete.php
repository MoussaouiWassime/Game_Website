<?php

declare(strict_types=1);

use Entity\Game;
use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;

try {
    if (!ctype_digit($_GET["gameId"]) || empty($_GET["gameId"])) {
        throw new ParameterException("L'id est invalide");
    } else {
        $game = Game::findById((int)$_GET["gameId"]);
        $game->delete();
        header('Location: /admin/game-save.php', true, 302);
        exit();
    }
} catch (ParameterException $e) {
    http_response_code(400);
} catch (EntityNotFoundException $e) {
    http_response_code(404);
} catch (Exception $e) {
    http_response_code(500);
}
