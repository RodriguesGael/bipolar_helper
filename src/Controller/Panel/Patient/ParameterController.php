<?php

namespace App\Controller\Panel\Patient;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
#[Route('/panel/patient')]

final class ParameterController extends AbstractController
{
    #[Route('/parameter', name: 'panel_patient_parameter')]
    public function index(): Response
    {
        return $this->render('panel/patient/parameter/index.html.twig', [
            'controller_name' => 'ParameterController',
        ]);
    }
}
