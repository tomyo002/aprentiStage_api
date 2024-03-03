<?php

declare(strict_types=1);

namespace App\Tests\Api;

use App\Entity\Poste;
use App\Entity\TagPoste;
use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class PostePatchCest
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

    public function anonymousUserForbiddenToPatchPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $I->sendPatch('/api/postes/1');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToPatchPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPatch('/api/postes/1');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanPatchPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $I->sendPatch('/api/postes/1');
        $I->seeResponseCodeIsSuccessful();
        $I->seeResponseIsJson();
        $I->seeResponseIsAnEntity(Poste::class, '/api/postes/1');
        $I->seeResponseIsAnItem(self::expectedProperties());
    }
}
