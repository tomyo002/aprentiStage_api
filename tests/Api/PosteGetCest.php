<?php

declare(strict_types=1);

namespace App\Tests\Api;

use App\Entity\Poste;
use App\Entity\TagPoste;
use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Factory\TagFactory;
use App\Factory\TagPosteFactory;
use App\Tests\Support\ApiTester;

class PosteGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'label' => 'string',
            'place' => 'string',
            'start_date' => 'string',
            'end_date' => 'string',
            'description' => 'string',
            'posteEtudiants' => 'array',
            'entreprise' => 'string',
            'tagPostes' => 'array',
            'startDate' => 'string',
            'endDate' => 'string',
        ];
    }

    public function getPostes(ApiTester $I): void
    {
        EntrepriseFactory::createMany(5);
        PosteFactory::createMany(5);
        $I->sendGet('/api/postes');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
    }

    public function getPosteById(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $I->sendGet('/api/postes/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(Poste::class, '/api/postes/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
