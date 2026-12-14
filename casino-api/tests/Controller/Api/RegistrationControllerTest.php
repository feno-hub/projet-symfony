<?php

namespace App\Tests\Controller\Api;

use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

class RegistrationControllerTest extends WebTestCase
{
    public function testSuccessfulRegistration(): void
    {
        $client = static::createClient();

        $uniqueId = bin2hex(random_bytes(5));

        $client->jsonRequest('POST', '/api/inscription', [
            'email' => 'test_' . $uniqueId . '@example.com',
            'username' => 'player_' . $uniqueId,
            'firstName' => 'Test',
            'lastName' => 'Player',
            'birthDate' => '1995-05-15',
            'country' => 'Madagascar',
            'phone' => '',
            'plainPassword' => 'TestPassword123!',
            'confirmPassword' => 'TestPassword123!',
            'currency' => 'EUR',
            'acceptTerms' => true,
            'acceptPrivacy' => true,
            'marketingConsent' => false,
            'promoCode' => null,
            'referralCode' => null,
        ]);

        $this->assertResponseStatusCodeSame(201);

        $response = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertTrue($response['success']);
        $this->assertArrayHasKey('user', $response);
        $this->assertArrayHasKey('referralCode', $response['user']);
    }

    public function testRegistrationWithExistingEmail(): void
    {
        $client = static::createClient();

        // Créer d'abord un compte
        $uniqueId = bin2hex(random_bytes(5));
        $email = 'duplicate_' . $uniqueId . '@example.com';

        $client->jsonRequest('POST', '/api/inscription', [
            'email' => $email,
            'username' => 'player_' . $uniqueId,
            'firstName' => 'Test',
            'lastName' => 'Player',
            'birthDate' => '1995-05-15',
            'country' => 'Madagascar',
            'plainPassword' => 'TestPassword123!',
            'confirmPassword' => 'TestPassword123!',
            'currency' => 'EUR',
            'acceptTerms' => true,
            'acceptPrivacy' => true,
            'marketingConsent' => false,
        ]);

        $this->assertResponseStatusCodeSame(201);

        // Essayer de réutiliser le même email
        $client->jsonRequest('POST', '/api/inscription', [
            'email' => $email,
            'username' => 'another_' . $uniqueId,
            'firstName' => 'Another',
            'lastName' => 'Player',
            'birthDate' => '1995-05-15',
            'country' => 'Madagascar',
            'plainPassword' => 'TestPassword123!',
            'confirmPassword' => 'TestPassword123!',
            'currency' => 'EUR',
            'acceptTerms' => true,
            'acceptPrivacy' => true,
            'marketingConsent' => false,
        ]);

        $this->assertResponseStatusCodeSame(409);
    }

    public function testRegistrationWithExistingUsername(): void
    {
        $client = static::createClient();

        $uniqueId = bin2hex(random_bytes(5));
        $username = 'player_' . $uniqueId;

        $baseData = [
            'firstName' => 'Test',
            'lastName' => 'Player',
            'birthDate' => '1995-05-15',
            'country' => 'Madagascar',
            'plainPassword' => 'TestPassword123!',
            'confirmPassword' => 'TestPassword123!',
            'currency' => 'EUR',
            'acceptTerms' => true,
            'acceptPrivacy' => true,
            'marketingConsent' => false,
        ];

        // Première inscription
        $client->jsonRequest('POST', '/api/inscription', array_merge(
            $baseData,
            [
                'email' => 'first_' . $uniqueId . '@example.com',
                'username' => $username,
            ]
        ));

        $this->assertResponseStatusCodeSame(201);

        // Deuxième inscription avec le même pseudo
        $client->jsonRequest('POST', '/api/inscription', array_merge(
            $baseData,
            [
                'email' => 'second_' . $uniqueId . '@example.com',
                'username' => $username,
            ]
        ));

        $this->assertResponseStatusCodeSame(409);
    }

    public function testRegistrationWithUnderageUser(): void
    {
        $client = static::createClient();

        $uniqueId = bin2hex(random_bytes(5));

        $client->jsonRequest('POST', '/api/inscription', [
            'email' => 'minor_' . $uniqueId . '@example.com',
            'username' => 'minor_' . $uniqueId,
            'firstName' => 'Young',
            'lastName' => 'Player',
            'birthDate' => (new \DateTime('-17 years'))->format('Y-m-d'),
            'country' => 'Madagascar',
            'plainPassword' => 'TestPassword123!',
            'confirmPassword' => 'TestPassword123!',
            'currency' => 'EUR',
            'acceptTerms' => true,
            'acceptPrivacy' => true,
            'marketingConsent' => false,
        ]);

        $this->assertResponseStatusCodeSame(422);

        $response = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertFalse($response['success']);
        $this->assertStringContainsString(
            '18 ans',
            $response['message']
        );
    }

    public function testRegistrationWithInvalidReferralCode(): void
    {
        $client = static::createClient();

        $uniqueId = bin2hex(random_bytes(5));

        $client->jsonRequest('POST', '/api/inscription', [
            'email' => 'referral_' . $uniqueId . '@example.com',
            'username' => 'referral_' . $uniqueId,
            'firstName' => 'Test',
            'lastName' => 'Player',
            'birthDate' => '1995-05-15',
            'country' => 'Madagascar',
            'plainPassword' => 'TestPassword123!',
            'confirmPassword' => 'TestPassword123!',
            'currency' => 'EUR',
            'acceptTerms' => true,
            'acceptPrivacy' => true,
            'marketingConsent' => false,
            'referralCode' => 'INVALID12345',
        ]);

        $this->assertResponseStatusCodeSame(422);

        $response = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertFalse($response['success']);
        $this->assertArrayHasKey('referralCode', $response['errors']);
    }



}
