<?php

declare(strict_types=1);

namespace App\Tests\Api\poste;

use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Tests\Support\ApiTester;
use DateTime;

class PosteFilterCest
{
    public function checkFilteringWorks(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne(['start_date' => new DateTime('2024-03-28'), 'place' => 'Place A']);
        PosteFactory::createOne(['start_date' => new DateTime('2024-03-27'), 'place' => 'Place B']);

        $I->sendGET('/api/postes', ['order[start_date]' => 'ASC', 'order[place]' => 'ASC']);

        $I->seeResponseCodeIs(200);

        $response = json_decode($I->grabResponse(), true);

        $startDate1 = new DateTime($response['hydra:member'][0]['start_date']);
        $startDate2 = new DateTime($response['hydra:member'][1]['start_date']);

        $I->assertTrue(
            $startDate1 < $startDate2
        );

        $I->assertEquals('Place B', $response['hydra:member'][0]['place']);
        $I->assertEquals('Place A', $response['hydra:member'][1]['place']);
    }
}