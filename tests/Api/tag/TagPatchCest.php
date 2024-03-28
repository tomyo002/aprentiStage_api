<?php

declare(strict_types=1);

namespace App\Tests\Api\tag;

use App\Entity\Tag;
use App\Factory\TagFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class TagPatchCest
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

    public function anonymousUserForbiddenToPatchTag(ApiTester $I): void
    {
        TagFactory::createOne();
        $I->sendPatch('/api/tags/1');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToPatchTag(ApiTester $I): void
    {
        TagFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPatch('/api/tags/1');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanPatchPoste(ApiTester $I): void
    {
        TagFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $I->sendPatch('/api/tags/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(Tag::class, '/api/tags/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
