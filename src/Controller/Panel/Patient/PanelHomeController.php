<?php

namespace App\Controller\Panel\Patient;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PanelHomeController extends AbstractController
{
    #[Route('/panel/patient', name: 'panel_patient_home')]
    public function index(): Response
    {
        return $this->render('panel/patient/panel_base.html.twig'/* panel/panel_home/index.html.twig */, [
            'controller_name' => 'PanelHomeController',
        ]);
    }
}
