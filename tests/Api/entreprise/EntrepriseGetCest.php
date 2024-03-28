<?php

declare(strict_types=1);

namespace App\Tests\Api\entreprise;

use App\Entity\Entreprise;
use App\Factory\EntrepriseFactory;
use App\Tests\Support\ApiTester;

class EntrepriseGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'address' => 'string',
            'postes' => 'array',
        ];
    }

    public function getEntreprises(ApiTester $I): void
    {
        EntrepriseFactory::createMany(5);
        $I->sendGet('/api/entreprises');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
    }

    public function getEntrepriseById(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $I->sendGet('/api/entreprises/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(Entreprise::class, '/api/entreprises/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
