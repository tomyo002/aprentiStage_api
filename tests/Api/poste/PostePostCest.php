<?php

declare(strict_types=1);

namespace App\Tests\Api\poste;

use App\Factory\EntrepriseFactory;
use App\Factory\PosteFactory;
use App\Factory\UserFactory;
use App\Tests\Support\ApiTester;
use Codeception\Util\HttpCode;

class PostePostCest
{
    public function anonymousUserForbiddenToPostPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $I->sendPost('/api/postes');
        $I->seeCurrentRouteIs('app_login');
        $I->seeResponseCodeIsSuccessful();
    }

    public function authenticatedUserForbiddenToPostPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        PosteFactory::createOne();
        $user = UserFactory::createOne();
        $I->amLoggedInAs($user->object());
        $I->sendPost('/api/postes');
        $I->seeResponseCodeIs(HttpCode::FORBIDDEN);
    }

    public function adminCanPostPoste(ApiTester $I): void
    {
        EntrepriseFactory::createOne();
        $user = UserFactory::createOne(['roles' => ['ROLE_ADMIN']]);
        $I->amLoggedInAs($user->object());
        $data = [
            'label' => 'string',
            'place' => 'string',
            'description' => 'string',
            'posteEtudiants' => [],
            'entreprise' => '/api/entreprises/1',
            'tagPostes' => [],
            'startDate' => '2024-03-03T13:37:17.891Z',
            'endDate' => '2024-03-03T13:37:17.891Z',
        ];
        $I->sendPost('/api/postes', $data);
        $I->seeResponseCodeIsSuccessful();
    }
}
