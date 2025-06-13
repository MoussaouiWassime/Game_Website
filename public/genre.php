<?php

declare(strict_types=1);

use Entity\Collection\GameCollection;
use Entity\Exception\EntityNotFoundException;
use Html\AppWebPage;

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    header('Location: /index.php', true, 302);
    exit();
}

if ($_GET['tri'] != 'name' && $_GET['tri'] != 'releaseYear') {
    header('Location: /index.php', true, 302);
    exit();
}



try {
    $genreId = (int)$_GET["id"];
    $tri = $_GET['tri'];
    $webPage = new AppWebPage();

    $genre = \Entity\Genre::findById($genreId);
    $res = $webPage->escapeString($genre->getDescription());
    $webPage->setTitle('Jeux vidéo '.$res);
    $webPage->appendContent("<div class='gnd'><div class='menu'>");


    $webPage->appendContent(
        <<<HTML
        <form action= "genre.php" method="GET">
        <p>Choix de tri :</p>
        <div>
            <input type="hidden" name="id" value="$genreId">
            <input type="radio" id="tri1" name="tri" value="name" />
            <label for="tri1">Nom</label>
        
            <input type="radio" id="tri2" name="tri" value="releaseYear" />
            <label for="tri2">Année</label>

          </div>
          <div>
            <button type="submit">Envoyer</button>
          </div>
    </form>
    HTML
    );


    $games = GameCollection::findByGenreId($genreId, $tri);

    $webPage->appendContent("<div class='accueil'><a href='/'>Accueil</a></div>");

    $webPage->appendContent("<div class='ajouter'><a href='admin/game-form.php'>Ajouter</a></div></div>");

    $webPage->appendContent('<div class="list">');

    foreach ($games as $g) {
        $res = $webPage->escapeString($g->getName());
        if ($g->getPosterId() !== null) {
            $webPage->appendContent("<div class='game'><img src='poster.php?posterId={$g->getPosterId()}' alt='poster du jeu'>");
        } else {
            $webPage->appendContent("<div class='game'><img src='img/game.jpg' alt='poster du jeu'>");
        }
        $webPage->appendContent(<<<HTML
            <img alt = 'Poster du jeu' src='poster.php?posterId={$g->getPosterId()}'>
            <div class='bloc'><div class='titre-annee'>
            <div class='titre'><a href='game.php?id={$g->getId()}'>$res</a></div>
            <div class='annee'>({$g->getReleaseYear()})</div></div>
            <div class='description'>{$g->getShortDescription()}</div></div></div>"
        HTML);
    }
    $webPage->appendContent('</div></div>');

    echo $webPage->toHtml();
} catch (EntityNotFoundException $e) {
    header('Location: /', true, 404);
    exit();
}
