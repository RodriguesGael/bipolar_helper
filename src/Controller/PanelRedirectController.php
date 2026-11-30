<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PanelRedirectController extends AbstractController
{
    #[Route('/panel', name: 'panel_redirect')]

    public function index() :Response
    {
        if ($this->isGranted('ROLE_PATIENT')) {
            return $this->redirectToRoute('panel_patient_home');
        } else if ($this->isGranted('ROLE_CAREGIVER')) {
            return $this->redirectToRoute('panel_caregiver_home');
        } else {
            $this->addFlash('danger','Vous ne posseder pas les droits pour accéder au panel');
            return $this->redirectToRoute('home');
        }
    }
}
