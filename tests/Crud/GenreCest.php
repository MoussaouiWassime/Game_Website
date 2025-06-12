<?php

declare(strict_types=1);

namespace Crud;

use Entity\Exception\EntityNotFoundException;
use Tests\CrudTester;

class GenreCest
{
    public function findById(CrudTester $I): void
    {
        $genre = (new \Entity\Genre())->findById(1);
        $I->assertSame(1, $genre->getId());
        $I->assertSame('Action', $genre->getDescription());
    }

    public function findByIdThrowsExceptionIfArtistDoesNotExist(CrudTester $I): void
    {
        $I->expectThrowable(EntityNotFoundException::class, function () {
            (new \Entity\Genre())->findById(PHP_INT_MAX);
        });
    }
}
