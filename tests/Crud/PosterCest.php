<?php

namespace Tests\Crud;

use Entity\Exception\EntityNotFoundException;
use Entity\Poster;
use Tests\CrudTester;

class PosterCest {
    public function findById(CrudTester $I)
    {
        $cover = Poster::findById(411);
        $I->assertSame(411, $cover->getId());
        $I->assertSame(file_get_contents(codecept_data_dir().'/cover/cover411.jpeg'), $cover->getJpeg());
    }

    public function findByIdThrowsExceptionIfCoverDoesNotExist(CrudTester $I)
    {
        $I->expectThrowable(EntityNotFoundException::class, function () {
            Poster::findById(PHP_INT_MAX);
        });
    }

}