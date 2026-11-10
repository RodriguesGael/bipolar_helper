<?php

namespace App\Controller\Panel;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PanelHomeController extends AbstractController
{
    #[Route('/panel', name: 'panel_home')]
    public function index(): Response
    {
        return $this->render('panel/panel_base.html.twig'/* panel/panel_home/index.html.twig */, [
            'controller_name' => 'PanelHomeController',
        ]);
    }
}
