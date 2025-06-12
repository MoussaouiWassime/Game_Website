<?php

declare(strict_types=1);

namespace Crud;

use Entity\Exception\EntityNotFoundException;
use Tests\CrudTester;

class DevelopperCest
{
    public function findById(CrudTester $I): void
    {
        $developer = (new \Entity\Developer())->findById(1);
        $I->assertSame(1, $developer->getId());
        $I->assertSame('Valve', $developer->getName());
    }

    public function findByIdThrowsExceptionIfArtistDoesNotExist(CrudTester $I): void
    {
        $I->expectThrowable(EntityNotFoundException::class, function () {
            (new \Entity\Category())->findById(PHP_INT_MAX);
        });
    }
}
