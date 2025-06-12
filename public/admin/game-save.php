<?php

declare(strict_types=1);

use Entity\Game;
use Entity\Exception\EntityNotFoundException;
use Entity\Exception\ParameterException;
use Html\Form\GameForm;

try {
    // Vérification des paramètres POST
    if (empty($_POST["name"])) {
        throw new ParameterException("Le nom est vide");
    }

    if (!isset($_POST["releaseYear"]) || !is_numeric($_POST["releaseYear"])) {
        throw new ParameterException("L'année de sortie est invalide");
    }

    if (empty($_POST["shortDescription"])) {
        throw new ParameterException("La description courte est vide");
    }

    if (!isset($_POST["price"]) || !is_numeric($_POST["price"])) {
        throw new ParameterException("Le prix est invalide");
    }

    if (!isset($_POST["windows"]) || !is_numeric($_POST["windows"])) {
        throw new ParameterException("Le champ Windows est invalide");
    }

    if (!isset($_POST["linux"]) || !is_numeric($_POST["linux"])) {
        throw new ParameterException("Le champ Linux est invalide");
    }

    if (!isset($_POST["mac"]) || !is_numeric($_POST["mac"])) {
        throw new ParameterException("Le champ Mac est invalide");
    }

    if (isset($_POST["metacritic"]) && !is_numeric($_POST["metacritic"])) {
        throw new ParameterException("Le score Metacritic est invalide");
    }

    if (!isset($_POST["developerId"]) || !is_numeric($_POST["developerId"])) {
        throw new ParameterException("L'ID du développeur est invalide");
    }

    if (!isset($_POST["posterId"]) || !is_numeric($_POST["posterId"])) {
        throw new ParameterException("L'ID de la poster est invalide");
    }

    // Nettoyage et assignation des paramètres
    $name = preg_replace('/<.*>/is', '', $_POST["name"]);
    $releaseYear = (int)$_POST["releaseYear"];
    $shortDescription = preg_replace('/<.*>/is', '', $_POST["shortDescription"]);
    $price = (int)$_POST["price"];
    $windows = (int)$_POST["windows"];
    $linux = (int)$_POST["linux"];
    $mac = (int)$_POST["mac"];
    $metacritic = isset($_POST["metacritic"]) ? (int)$_POST["metacritic"] : null;
    $developerId = (int)$_POST["developerId"];
    $posterId = (int)$_POST["posterId"];
    $id = isset($_POST["id"]) ? (int)$_POST["id"] : null;

    // Création de l'objet Game
    $game = Game::create($name, $releaseYear, $shortDescription, $price, $windows, $linux, $mac, $metacritic, $developerId, $posterId, $id);
    $game->save();

    // Redirection après sauvegarde
    $form = new GameForm($game);
    header('Location: /admin/game-save.php', true, 302);
    exit();

} catch (ParameterException $e) {
    http_response_code(400);
} catch (Exception $e) {
    http_response_code(500);
}
