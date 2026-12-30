<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use App\DataFixtures\AppFixtures;
use PHPUnit\Framework\Attributes\Group;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

#[Group('functional')]
final class AuthActionTest extends WebTestCase
{
    public function testLoginWithBadCredentialsFails(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/login');

        $form = $crawler->selectButton('Se connecter')->form();
        $form['_username'] = AppFixtures::USER_EMAIL;
        $form['_password'] = 'mauvais-mot-de-passe';
        $client->submit($form);

        self::assertResponseRedirects('/login');
        $client->followRedirect();
        self::assertSelectorTextContains('.alert-danger', '');
    }

    public function testLoginWithFixturesUserSucceeds(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/login');

        $form = $crawler->selectButton('Se connecter')->form();
        $form['_username'] = AppFixtures::USER_EMAIL;
        $form['_password'] = AppFixtures::USER_PASSWORD;
        $client->submit($form);

        self::assertResponseRedirects('/');
        $client->followRedirect();
        self::assertResponseIsSuccessful();
        self::assertSelectorExists('nav');
        self::assertSelectorTextContains('nav', 'Déconnexion');
        self::assertSelectorTextContains('nav', AppFixtures::USER_EMAIL);
    }

    public function testLogout(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/login');

        $form = $crawler->selectButton('Se connecter')->form();
        $form['_username'] = AppFixtures::USER_EMAIL;
        $form['_password'] = AppFixtures::USER_PASSWORD;
        $client->submit($form);
        $client->followRedirect();
        self::assertSelectorTextContains('nav', 'Déconnexion');

        $client->request('GET', '/logout');
        self::assertResponseRedirects();
        $client->followRedirect();
        self::assertSelectorTextContains('nav', 'Connexion');
    }

    public function testRegisterCreatesUserAndLogsIn(): void
    {
        $client = self::createClient();
        $crawler = $client->request('GET', '/register');

        $form = $crawler->selectButton("S'inscrire")->form();
        $form['registration_form[firstName]'] = 'Marie';
        $form['registration_form[lastName]'] = 'Martin';
        $form['registration_form[email]'] = 'marie.martin@example.com';
        $form['registration_form[phone]'] = '0698765432';
        $form['registration_form[plainPassword][first]'] = 'motdepasse123';
        $form['registration_form[plainPassword][second]'] = 'motdepasse123';
        $form['registration_form[acceptTerms]'] = true;
        $client->submit($form);

        self::assertResponseRedirects('/');
        $client->followRedirect();
        self::assertSelectorTextContains('nav', 'marie.martin@example.com');
    }
}
