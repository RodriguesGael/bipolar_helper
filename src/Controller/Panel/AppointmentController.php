<?php

namespace App\Controller\Panel;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/panel')]
final class AppointmentController extends AbstractController
{
    #[Route('/appointment', name: 'panel_appointment')]
    public function index(): Response
    {
        return $this->render('panel/appointment/index.html.twig', [
            'controller_name' => 'AppointmentController',
        ]);
    }
}
