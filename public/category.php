<?php

declare(strict_types=1);

use Entity\Collection\GameCollection;
use Entity\Exception\EntityNotFoundException;
use Html\AppWebPage;

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header('Location: /index.php', true, 302);
    exit();
}

try {
    $ctgId = (int)$_GET["id"];
    $webPage = new AppWebPage();

    $category = \Entity\Category::findById($ctgId);
    $res = $webPage->escapeString($category->getDescription());
    $webPage->setTitle('Jeux vidéo '.$res);

    $games = GameCollection::findByCategoryId($ctgId);

    $webPage->appendContent("<div class='accueil'><a href='/'>Accueil</a></div>");

    $webPage->appendContent("<div class='ajouter'><a href='admin/game-form.php'>Ajouter</a></div></div>");

    $webPage->appendContent('<div class="list">');

    foreach ($games as $g) {
        $res = $webPage->escapeString($g->getName());
        $webPage->appendContent("<div class='game'><img alt = 'Poster du jeu' src='poster.php?posterId={$g->getPosterId()}'><div class='bloc'><div class='titre'><a href='game.php?id=".$g->getId()."'>$res</a></div><div class='description'>{$g->getShortDescription()}</div></div></div>");
    }
    $webPage->appendContent('</div>');

    echo $webPage->toHtml();
} catch (EntityNotFoundException $e) {
    header('Location: /', true, 404);
    exit();

}
