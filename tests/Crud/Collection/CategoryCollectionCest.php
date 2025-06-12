<?php

declare(strict_types=1);

namespace Crud\Collection;

use Entity\Category;
use Entity\Collection\CategoryCollection;
use Tests\CrudTester;

class CategoryCollectionCest
{
    public function findAll(CrudTester $I): void
    {
        $expectedCategories = [
            ['id' => 1, 'description' => 'Multi-player'],
            ['id' => 2, 'description' => 'PvP'],
            ['id' => 3, 'description' => 'Online PvP'],
            ['id' => 4, 'description' => 'Shared/Split Screen PvP'],
            ['id' => 5, 'description' => 'Valve Anti-Cheat enabled'],
            ['id' => 6, 'description' => 'Family Sharing'],
            ['id' => 12, 'description' => 'Remote Play Together'],
            ['id' => 24, 'description' => 'Single-player'],
            ['id' => 37, 'description' => 'Full controller support'],
            ['id' => 38, 'description' => 'Steam Cloud'],
            ['id' => 40, 'description' => 'Remote Play on Phone'],
            ['id' => 41, 'description' => 'Remote Play on Tablet'],
            ['id' => 50, 'description' => 'Steam Achievements'],
            ['id' => 52, 'description' => 'Steam Trading Cards'],
            ['id' => 53, 'description' => 'Captions available'],
            ['id' => 54, 'description' => 'Steam Workshop'],
            ['id' => 56, 'description' => 'Includes Source SDK'],
            ['id' => 57, 'description' => 'Commentary available'],
            ['id' => 62, 'description' => 'Steam Timeline'],
            ['id' => 64, 'description' => 'Cross-Platform Multiplayer'],
            ['id' => 68, 'description' => 'Stats'],
            ['id' => 86, 'description' => 'Includes level editor'],
            ['id' => 98, 'description' => 'In-App Purchases'],
            ['id' => 99, 'description' => 'Partial Controller Support'],
            ['id' => 108, 'description' => 'Co-op'],
            ['id' => 115, 'description' => 'Steam Leaderboards'],
            ['id' => 118, 'description' => 'Remote Play on TV'],
            ['id' => 125, 'description' => 'Online Co-op'],
            ['id' => 146, 'description' => 'SteamVR Collectibles'],
            ['id' => 154, 'description' => 'Shared/Split Screen Co-op'],
            ['id' => 155, 'description' => 'Shared/Split Screen'],
            ['id' => 215, 'description' => 'LAN PvP'],
            ['id' => 231, 'description' => 'LAN Co-op'],
            ['id' => 796, 'description' => 'MMO'],
            ['id' => 1559, 'description' => 'Mods'],
            ['id' => 1560, 'description' => 'Mods (require HL2)'],
            ['id' => 4578, 'description' => 'Steam Turn Notifications'],
            ['id' => 5931, 'description' => 'Tracked Controller Support'],
            ['id' => 5932, 'description' => 'VR Supported'],
            ['id' => 5934, 'description' => 'VR Support'],
            ['id' => 7918, 'description' => 'HDR available'],
            ['id' => 13008, 'description' => 'VR Only'],

        ];

        $categories = (new CategoryCollection())->findAll();
        $I->assertCount(count($expectedCategories), $categories);
        $I->assertContainsOnlyInstancesOf(Category::class, $categories);
        foreach ($categories as $index => $category) {
            $expectedCategory = $expectedCategories[$index];
            $I->assertEquals($expectedCategory['id'], $category->getId());
            $I->assertEquals($expectedCategory['description'], $category->getDescription());
        }
    }


    public function findByGameId(CrudTester $I): void
    {
        $expectedCategories = [
            ['id' => 6, 'description' => 'Family Sharing'],
            ['id' => 24, 'description' => 'Single-player']
        ];
        $categories = CategoryCollection::findByGameId(1434230);
        $I->assertCount(count($expectedCategories), $categories);
        $I->assertContainsOnlyInstancesOf(Category::class, $categories);
        foreach ($categories as $index => $category) {
            $expectedCategory = $expectedCategories[$index];
            $I->assertEquals($expectedCategory['id'], $category->getId());
            $I->assertEquals($expectedCategory['description'], $category->getDescription());
        }
    }
}
