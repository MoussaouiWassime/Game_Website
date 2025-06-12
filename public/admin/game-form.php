<?php

declare(strict_types=1);

use Entity\Game;
use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;

try {
    if (!isset($_GET["gameId"])) {
        $game = null;
    } else {
        if (!ctype_digit($_GET["gameId"])) {
            throw new ParameterException("L'id est invalide");
        } else {
            $game = Game::findById((int)$_GET["gameId"]);
        }
    }

    $form = new \Html\Form\GameForm($game);
    $appWebPage = new \Html\AppWebPage();
    $appWebPage->appendContent($form->getHtmlForm("game-save.php"));
    echo $appWebPage->toHtml();

} catch (ParameterException $e) {
    http_response_code(400);
} catch (EntityNotFoundException $e) {
    http_response_code(404);
} catch (Exception $e) {
    http_response_code(500);
}
