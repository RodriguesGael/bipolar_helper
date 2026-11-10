<?php

namespace App\Controller\Panel;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/panel')]

final class ParameterController extends AbstractController
{
    #[Route('/parameter', name: 'panel_parameter')]
    public function index(): Response
    {
        return $this->render('panel/parameter/index.html.twig', [
            'controller_name' => 'ParameterController',
        ]);
    }
}
