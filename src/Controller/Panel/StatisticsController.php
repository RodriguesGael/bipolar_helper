<?php

namespace App\Controller\Panel;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/panel')]

final class StatisticsController extends AbstractController
{
    #[Route('/statistics', name: 'panel_statistics')]
    public function index(): Response
    {
        return $this->render('panel/statistics/index.html.twig', [
            'controller_name' => 'StatisticsController',
        ]);
    }
}
