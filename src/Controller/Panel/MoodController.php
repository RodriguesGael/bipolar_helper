<?php

namespace App\Controller\Panel;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/panel')]

final class MoodController extends AbstractController
{
    #[Route('/mood', name: 'panel_mood')]
    public function index(): Response
    {
        return $this->render('panel/mood/index.html.twig', [
            'controller_name' => 'MoodController',
        ]);
    }
}
