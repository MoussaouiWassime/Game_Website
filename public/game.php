<?php

declare(strict_types=1);

use Entity\Game;
use Html\AppWebPage;

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: /index.php', true, 302);
    exit();
}

$gameId = intval($_GET['id']);

$webPage = new AppWebPage();

try {
    $game = Game::findById($gameId);
    $nameGame = $webPage -> escapeString($game -> getName());
} catch (Exception $e) {
    http_response_code(404);
    exit();
}

$gameGenres = $game->getGenres();
$gameCategories = $game->getCategories();
$gameDescription = $webPage->escapeString($game->getShortDescription());
$gameMetacritics = $game->getMetacritic();
$gamePriceEuro = $game->getPrice()/100;

$title = "Jeu vidéo - $nameGame";

$webPage -> setTitle($title);
$webPage -> appendContent('<div class="content">');
$webPage -> appendContent('<div class="os-year"<div class="os">');
if ($game->getWindows() == 1) {
    $webPage -> appendContent('Windows');
}
if ($game->getLinux() == 1) {
    $webPage -> appendContent('Linux');
}
if ($game->getMac() == 1) {
    $webPage -> appendContent('Mac');
}
$webPage -> appendContent('</div>');

$webPage -> appendContent("<div class='year'>" . (string)$game->getReleaseYear() . "</div>");

$webPage -> appendContent(<<<HTML

    <div class="critics-price">
        <div class = "critics">$gameMetacritics</div>
        <div class="price">$gamePriceEuro</div>
    </div>
    <div class="Description">$gameDescription</div>
HTML);

$webPage -> appendContent('<div class ="genre-categorie">');

$webPage->appendContent('<div class="genres">');
foreach ($gameGenres as $genre) {
    $genreId = $genre->getId();
    $genreDescription = $webPage->escapeString($genre->getDescription());
    $webPage->appendContent("<a href='/genre.php?id=$genreId'>$genreDescription</a> ");
}
$webPage->appendContent('</div>');

$webPage->appendContent('<div class="categories">');
foreach ($gameCategories as $category) {
    $categoryId = $category->getId();
    $categoryDescription = $webPage->escapeString($category->getDescription());
    $webPage->appendContent("<a href='/genre.php?id=$categoryId'>$categoryDescription</a> ");
}
$webPage->appendContent('</div></div>');

echo $webPage->toHTML();
