<?php

namespace App\Controller\Panel\Patient;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_PATIENT')]
final class PanelHomeController extends AbstractController
{
    #[Route('/panel/patient', name: 'panel_patient_home')]
    public function index(): Response
    {
        return $this->render('panel/patient/panel_home/index.html.twig', [
            
        ]);
    }
}
