<?php

declare(strict_types=1);

use Entity\Exception\EntityNotFoundException;
use Tests\CrudTester;

class GameCest
{
    public function findById(CrudTester $I): void
    {
        $game = (new \Entity\Game())->findById(20);
        $I->assertSame(20, $game->getId());
        $I->assertSame('Team Fortress Classic', $game->getName());
        $I->assertSame('One of the most popular online action games of all time, Team Fortress Classic features over nine character classes -- from Medic to Spy to Demolition Man -- enlisted in a unique style of online team warfare. Each character class possesses unique weapons, items, and abilities, as teams compete online in a variety of game play modes.', $game->getShortDescription());
        $I->assertSame(499, $game->getPrice());
        $I->assertSame(1, $game->getWindows());
        $I->assertSame(1, $game->getLinux());
        $I->assertSame(1, $game->getMac());
        $I->assertSame(null, $game->getMetacritic());
        $I->assertSame(348, $game->getPosterId());
    }

    public function findByIdThrowsExceptionIfArtistDoesNotExist(CrudTester $I): void
    {
        $I->expectThrowable(EntityNotFoundException::class, function () {
            (new \Entity\Game())->findById(PHP_INT_MAX);
        });
    }
}
