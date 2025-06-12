<?php

declare(strict_types=1);

$webpage = new \Html\WebPage();

$g = new \Entity\Collection\GenreCollection();
$c = new \Entity\Collection\CategoryCollection();

$webpage->appendCssUrl("css/style.css");

$tab_genre = $g->findAll();
$tab_category = $c->findAll();

$webpage->appendContent("<div class='header'><h1>Jeux Vidéo</h1></div>");
$webpage->appendContent("<div class='content'><div class='genres'><h2>Genres</h2>");

for ($i = 0; $i < count($tab_genre);$i++) {
    $res = $webpage->escapeString("{$tab_genre[$i]->getDescription()}");
    $webpage->appendContent("<div class='a'><a href='genre.php?id=".$tab_genre[$i]->getId()."&tri=name'>$res</a></div>");
}

$webpage->appendContent("</div><div class='categories'><h2>Catégories</h2>");
for ($i = 0; $i < count($tab_category);$i++) {
    $res = $webpage->escapeString("{$tab_category[$i]->getDescription()}");
    $webpage->appendContent("<div class='a'><a href='category.php?id=".$tab_category[$i]->getId()."&tri=name'>$res</a></div>");
}
$webpage->appendContent("</div></div>");

echo $webpage->toHTML();




