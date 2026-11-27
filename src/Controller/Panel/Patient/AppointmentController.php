<?php

namespace App\Controller\Panel\Patient;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/panel/patient')]
final class AppointmentController extends AbstractController
{
    #[Route('/appointment', name: 'panel_patient_appointment')]
    public function index(): Response
    {
        return $this->render('panel/patient/appointment/index.html.twig', [
            'controller_name' => 'AppointmentController',
        ]);
    }
}
