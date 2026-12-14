<?php

namespace App\Tests\Controller\Api;

use App\Entity\User;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class LoginControllerTest extends WebTestCase
{
    public function testLoginWithInvalidCredentials(): void
    {
        $client = static::createClient();

        $client->jsonRequest('POST', '/api/connexion', [
            'email' => 'inexistant@example.com',
            'password' => 'MauvaisMotDePasse123!',
        ]);

        $this->assertResponseStatusCodeSame(401);

        $response = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertFalse($response['success']);

        $this->assertSame(
            'Adresse e-mail ou mot de passe incorrect.',
            $response['message']
        );
    }

    public function testLoginWithValidCredentials(): void
    {
        $client = static::createClient();

        $container = static::getContainer();

        $entityManager = $container->get('doctrine')->getManager();

        $user = new User();
        
        $email = 'logintest_' . uniqid() . '@example.com';
        $username = 'logintest_' . uniqid();
        $referralCode = strtoupper('LOGIN' . bin2hex(random_bytes(4)));

        $user
            ->setEmail($email)
            ->setUsername($username)
            ->setFirstName('Test')
            ->setLastName('Login')
            ->setBirthDate(new \DateTime('1995-01-01'))
            ->setCountry('Madagascar')
            ->setReferralCode($referralCode)
            ->setIsVerified(true)
            ->setIsActive(true)
            ->setAcceptTerms(true)
            ->setAcceptPrivacy(true)
            ->setIsAdult(true);
        
        $hasher = $container->get(UserPasswordHasherInterface::class);

        $user->setPassword(
            $hasher->hashPassword($user, 'TestPassword123!')
        );

        $entityManager->persist($user);
        $entityManager->flush();

        $client->jsonRequest('POST', '/api/connexion', [
            'email' => $email,
            'password' => 'TestPassword123!',
        ]);

        $this->assertResponseIsSuccessful();

        $response = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertTrue($response['success']);
        $this->assertSame($email, $response['user']['email']);
        $this->assertSame($username, $response['user']['username']);
    }

    public function testLoginWithUnverifiedAccount(): void
    {
        $client = static::createClient();

        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();

        $user = new User();

        $email = 'unverified_' . uniqid() . '@example.com';
        $username = 'unverified_' . uniqid();
        $referralCode = strtoupper('UNVERIFIED' . bin2hex(random_bytes(4)));

        $user
            ->setEmail($email)
            ->setUsername($username)
            ->setFirstName('Test')
            ->setLastName('Unverified')
            ->setBirthDate(new \DateTime('1995-01-01'))
            ->setCountry('Madagascar')
            ->setReferralCode($referralCode)
            ->setIsVerified(false)
            ->setIsActive(true)
            ->setAcceptTerms(true)
            ->setAcceptPrivacy(true)
            ->setIsAdult(true);

        $hasher = $container->get(
            UserPasswordHasherInterface::class
        );

        $user->setPassword(
            $hasher->hashPassword($user, 'TestPassword123!')
        );

        $entityManager->persist($user);
        $entityManager->flush();

        $client->jsonRequest('POST', '/api/connexion', [
            'email' => $email,
            'password' => 'TestPassword123!',
        ]);

        $this->assertResponseStatusCodeSame(401);

        $response = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertFalse($response['success']);
    }

    public function testLoginWithInactiveAccount(): void
    {
        $client = static::createClient();

        $container = static::getContainer();
        $entityManager = $container->get('doctrine')->getManager();

        $user = new User();

        $email = 'inactive_' . uniqid() . '@example.com';
        $username = 'inactive_' . uniqid();
        $referralCode = strtoupper('INACTIVE' . bin2hex(random_bytes(4)));

        $user
            ->setEmail($email)
            ->setUsername($username)
            ->setFirstName('Test')
            ->setLastName('Inactive')
            ->setBirthDate(new \DateTime('1995-01-01'))
            ->setCountry('Madagascar')
            ->setReferralCode($referralCode)
            ->setIsVerified(true)
            ->setIsActive(false)
            ->setAcceptTerms(true)
            ->setAcceptPrivacy(true)
            ->setIsAdult(true);

        $hasher = $container->get(
            UserPasswordHasherInterface::class
        );

        $user->setPassword(
            $hasher->hashPassword($user, 'TestPassword123!')
        );

        $entityManager->persist($user);
        $entityManager->flush();

        $client->jsonRequest('POST', '/api/connexion', [
            'email' => $email,
            'password' => 'TestPassword123!',
        ]);

        $this->assertResponseStatusCodeSame(401);

        $response = json_decode(
            $client->getResponse()->getContent(),
            true
        );

        $this->assertFalse($response['success']);
    }


}
