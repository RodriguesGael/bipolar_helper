<?php

namespace App\Controller\Panel\Patient;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/patient')]
#[IsGranted('ROLE_PATIENT')]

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
