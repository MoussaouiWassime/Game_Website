<?php

namespace Tests\Crud;

use Entity\Exception\EntityNotFoundException;
use Entity\Poster;
use Tests\CrudTester;

class PosterCest
{

    public function findByIdThrowsExceptionIfCoverDoesNotExist(CrudTester $I)
    {
        $I->expectThrowable(EntityNotFoundException::class, function () {
            Poster::findById(PHP_INT_MAX);
        });
    }

}