<?php

namespace App\Controller\Panel;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/panel')]

final class HealthController extends AbstractController
{
    #[Route('/health', name: 'panel_health')]
    public function index(): Response
    {
        return $this->render('panel/health/index.html.twig', [
            'controller_name' => 'HealthController',
        ]);
    }
}
