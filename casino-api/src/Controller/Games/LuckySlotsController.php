<?php

namespace App\Controller\Games;

use App\Entity\User;
use App\Service\LuckySlotsService;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/games/lucky-slots')]
class LuckySlotsController extends AbstractController
{
    public function __construct(
        private LuckySlotsService $luckySlotsService
    ) {
    }

    #[Route('/spin', name: 'api_lucky_slots_spin', methods: ['POST'])]
    public function spin(Request $request): JsonResponse
    {
        $user = $this->getUser();

        if (!$user instanceof User) {
            return $this->json([
                'success' => false,
                'message' => 'Authentification requise.',
            ], 401);
        }

        try {
            $data = json_decode(
                $request->getContent(),
                true,
                512,
                JSON_THROW_ON_ERROR
            );

            if (!is_array($data) || !isset($data['bet'])) {
                return $this->json([
                    'success' => false,
                    'message' => 'Veuillez préciser votre mise.',
                ], 400);
            }

            if (!is_int($data['bet'])) {
                return $this->json([
                    'success' => false,
                    'message' => 'La mise doit être un nombre entier.',
                ], 400);
            }

            $result = $this->luckySlotsService->spin(
                $user,
                $data['bet']
            );

            return $this->json($result);
        } catch (\JsonException $exception) {
            return $this->json([
                'success' => false,
                'message' => 'Format JSON invalide.',
            ], 400);
        } catch (InvalidArgumentException $exception) {
            return $this->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 400);
        } catch (RuntimeException $exception) {
            return $this->json([
                'success' => false,
                'message' => $exception->getMessage(),
            ], 400);
        } catch (\Throwable $exception) {
            return $this->json([
                'success' => false,
                'message' => 'Une erreur est survenue pendant la partie.',
            ], 500);
        }
    }
}
