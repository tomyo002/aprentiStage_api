<?php

declare(strict_types=1);

namespace App\Tests\Api\entreprise;

use App\Entity\Entreprise;
use App\Factory\EntrepriseFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class EntreprisePatchCest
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

    public function anonymousUserForbiddenToPatchEntreprise(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $I->sendPatch('/api/entreprises/1');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToPatchEntreprise(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPatch('/api/entreprises/1');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanPatchEntreprise(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $I->sendPatch('/api/entreprises/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(Entreprise::class, '/api/entreprises/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
