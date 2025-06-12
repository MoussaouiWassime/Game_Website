<?php

declare(strict_types=1);

use Entity\Collection\GenreCollection;
use Entity\Genre;
use Tests\CrudTester;

class GenreCollectionCest
{
    public function findAll(CrudTester $I): void
    {
        $expectedGenres = [
            ['id' => 1, 'description' => 'Action'],
            ['id' => 16, 'description' => 'Free To Play'],
            ['id' => 20, 'description' => 'Strategy'],
            ['id' => 23, 'description' => 'Adventure'],
            ['id' => 28, 'description' => 'Indie'],
            ['id' => 47, 'description' => 'RPG'],
            ['id' => 69, 'description' => 'Casual'],
            ['id' => 79, 'description' => 'Simulation'],
            ['id' => 99, 'description' => 'Racing'],
            ['id' => 223, 'description' => 'Massively Multiplayer'],
            ['id' => 257, 'description' => 'Violent'],
            ['id' => 280, 'description' => 'Sports'],
            ['id' => 532, 'description' => 'Early Access'],
            ['id' => 2630, 'description' => 'Gore'],
            ['id' => 19320, 'description' => 'Movie'],
            ['id' => 35225, 'description' => 'Audio Production'],
            ['id' => 37339, 'description' => 'Education'],
            ['id' => 37340, 'description' => 'Software Training'],
            ['id' => 37367, 'description' => 'Utilities'],
            ['id' => 38093, 'description' => 'Design & Illustration'],
            ['id' => 48734, 'description' => 'Animation & Modeling'],
            ['id' => 48739, 'description' => 'Web Publishing'],
            ['id' => 60741, 'description' => 'Accounting'],
            ['id' => 62140, 'description' => 'Video Production'],
            ['id' => 69085, 'description' => 'Photo Editing'],
            ['id' => 80934, 'description' => 'Game Development'],
            ['id' => 121425, 'description' => 'Documentary'],
            ['id' => 121426, 'description' => 'Episodic'],
            ['id' => 121427, 'description' => 'Short'],
            ['id' => 121428, 'description' => 'Tutorial'],
            ['id' => 121429, 'description' => '360 Video']
        ];

        $genres = (new GenreCollection())->findAll();
        $I->assertCount(count($expectedGenres), $genres);
        $I->assertContainsOnlyInstancesOf(Genre::class, $genres);
        foreach ($genres as $index => $genre) {
            $expectedGenre = $expectedGenres[$index];
            $I->assertEquals($expectedGenre['id'], $genre->getId());
            $I->assertEquals($expectedGenre['description'], $genre->getDescription());
        }
    }

    public function findByGameId(CrudTester $I) : void
    {
        $expectedGenres = [
            ['id' => 47, 'description' => 'RPG'],
            ['id' => 48739, 'description' => 'Web Publishing'],
        ];
        $genres = GenreCollection::findByGameId(2342230);
        $I->assertCount(count($expectedGenres), $genres);
        $I->assertContainsOnlyInstancesOf(Genre::class, $genres);
        foreach ($genres as $index => $genre) {
            $expectedGenre = $expectedGenres[$index];
            $I->assertEquals($expectedGenre['id'], $genre->getId());
            $I->assertEquals($expectedGenre['description'], $genre->getDescription());
        }
    }
}
