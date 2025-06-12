<?php

declare(strict_types=1);

namespace Crud;

use Entity\Exception\EntityNotFoundException;
use Tests\CrudTester;

class CategoryCest
{
    public function findById(CrudTester $I): void
    {
        $category = (new \Entity\Category())->findById(1);
        $I->assertSame(1, $category->getId());
        $I->assertSame('Multi-player', $category->getDescription());
    }

    public function findByIdThrowsExceptionIfArtistDoesNotExist(CrudTester $I): void
    {
        $I->expectThrowable(EntityNotFoundException::class, function () {
            (new \Entity\Category())->findById(PHP_INT_MAX);
        });
    }
}
