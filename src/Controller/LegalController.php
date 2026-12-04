<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LegalController extends AbstractController
{
    #[Route('/conditions', name: 'legal_conditions')]
    public function conditions(): Response
    {
        return $this->render('legal/conditions.html.twig', []);
    }

    #[Route('/contact', name: 'legal_contact')]
    public function contact(): Response
    {
        return $this->render('legal/contact.html.twig', []);
    }
}
