<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;

class HealthcheckController extends AbstractController
{
    #[Route('/health', name: 'app_health', methods: ['GET'])]
    public function health(): JsonResponse
    {
        return $this->json([
            'status' => 'ok',
            'php' => PHP_VERSION,
            'env' => $this->getParameter('kernel.environment'),
            'time' => (new \DateTimeImmutable())->format(DATE_ATOM),
        ]);
    }
}
