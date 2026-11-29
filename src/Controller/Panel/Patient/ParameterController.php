<?php

namespace App\Controller\Panel\Patient;

use App\Entity\Access;
use App\Repository\AccessRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/patient')]
#[IsGranted('ROLE_PATIENT')]
final class ParameterController extends AbstractController
{
    #[Route('/parameter', name: 'panel_patient_parameter')]
    public function index(AccessRepository $accessRepository): Response
    {
        $pendingAccesses = $accessRepository->findBy(['patient' => $this->getUser(), 'status' => 'pending']);
        $acceptedAccesses = $accessRepository->findBy(['patient' => $this->getUser(), 'status' => 'accepted']);

        return $this->render('panel/patient/parameter/index.html.twig', [
            'pendingAccesses' => $pendingAccesses,
            'acceptedAccesses' => $acceptedAccesses,
        ]);
    }

    #[Route('/parameter/access/{id}/accept', name: 'panel_patient_access_accept', methods: ['POST'])]
    public function acceptAccess(Request $request, Access $access, EntityManagerInterface $em): Response
    {
        // le patient ne peut gerer que ses propres demandes
        if ($access->getPatient() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('access' . $access->getId(), $request->getPayload()->getString('_token'))) {
            $access->setStatus('accepted');
            $em->flush();
            $this->addFlash('success', 'Accès autorisé');
        }

        return $this->redirectToRoute('panel_patient_parameter');
    }

    // sert a refuser une demande en attente et a revoquer un acces deja autorise
    #[Route('/parameter/access/{id}/refuse', name: 'panel_patient_access_refuse', methods: ['POST'])]
    public function refuseAccess(Request $request, Access $access, EntityManagerInterface $em): Response
    {
        if ($access->getPatient() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('access' . $access->getId(), $request->getPayload()->getString('_token'))) {
            $message = $access->getStatus() === 'accepted' ? 'Accès révoqué' : 'Demande refusée';
            $access->setStatus('refused');
            $em->flush();
            $this->addFlash('success', $message);
        }

        return $this->redirectToRoute('panel_patient_parameter');
    }
}
