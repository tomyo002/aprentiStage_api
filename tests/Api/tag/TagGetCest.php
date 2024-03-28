<?php

declare(strict_types=1);

namespace App\Tests\Api\tag;

use App\Entity\Tag;
use App\Factory\TagFactory;
use App\Tests\Support\ApiTester;

class TagGetCest
{
    protected static function expectedProperties(): array
    {
        return [
            'id' => 'integer',
            'name' => 'string',
            'description' => 'string',
            'tagPostes' => 'array',
        ];
    }

    public function getTags(ApiTester $I): void
    {
        TagFactory::createMany(5);
        $I->sendGet('/api/tags');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
    }

    public function getTagById(ApiTester $I): void
    {
        TagFactory::createOne();
        $I->sendGet('/api/tags/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(Tag::class, '/api/tags/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
