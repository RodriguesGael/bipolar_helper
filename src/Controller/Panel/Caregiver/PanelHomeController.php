<?php

namespace App\Controller\Panel\Caregiver;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_CAREGIVER')]
final class PanelHomeController extends AbstractController
{
    #[Route('/panel/caregiver', name: 'panel_caregiver_home')]
    public function index(): Response
    {
        return $this->render('panel/caregiver/panel_home/index.html.twig', [
            
        ]);
    }
}
