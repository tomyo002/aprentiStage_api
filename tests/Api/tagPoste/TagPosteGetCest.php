<?php

declare(strict_types=1);

namespace App\Tests\Api\tagPoste;

use App\Entity\TagPoste;
use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Factory\TagFactory;
use App\Factory\TagPosteFactory;
use App\Tests\Support\ApiTester;

class TagPosteGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'poste' => 'string',
            'tag' => 'string',
        ];
    }

    public function getTagPostes(ApiTester $I): void
    {
        EntrepriseFactory::createMany(5);
        PosteFactory::createMany(5);
        TagFactory::createMany(5);
        TagPosteFactory::createMany(5);
        $I->sendGet('/api/tag_postes');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
    }

    public function getTagPosteById(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        TagFactory::createOne();
        TagPosteFactory::createOne();
        $I->sendGet('/api/tag_postes/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(TagPoste::class, '/api/tag_postes/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
