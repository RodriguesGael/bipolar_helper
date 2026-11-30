<?php

namespace App\Controller\Panel\Caregiver;

use App\Entity\Access;
use App\Form\AccessFormType;
use App\Repository\AccessRepository;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_CAREGIVER')]
#[Route('/panel/caregiver')]

final class PatientListController extends AbstractController
{
    #[Route('/patientList', name: 'panel_caregiver_patient_list')]
    public function index(AccessRepository $accessRepository, PatientRepository $patientRepository, EntityManagerInterface $em, Request $request): Response
    {

        $accesses = $accessRepository->findAllByCaregiver($this->getUser());
        $access = new Access();
        $form = $this->createForm(AccessFormType::class, $access);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $email = $form->get('email')->getData();
            $patient = $patientRepository->findOneBy(['email' => $email]);

            if (!$patient) {
                $this->addFlash('danger', 'Aucun patient trouvé avec cet email');
                return $this->redirectToRoute('panel_caregiver_patient_list');
            }

            // une seule demande par couple soignant/patient
            $existingAccess = $accessRepository->findOneBy([
                'patient' => $patient,
                'caregiver' => $this->getUser(),
            ]);

            if ($existingAccess) {
                $this->addFlash('danger', 'Une demande existe déjà pour ce patient');
                return $this->redirectToRoute('panel_caregiver_patient_list');
            }

            $access->setPatient($patient);
            $access->setCaregiver($this->getUser());
            $access->setStatus('pending');

            $em->persist($access);
            $em->flush();

            $this->addFlash('success', 'Demande envoyée');
            return $this->redirectToRoute('panel_caregiver_patient_list');
        }

        return $this->render('panel/caregiver/patient_list/index.html.twig', [
            'accesses' => $accesses,//itérer sur tout les accés lié au soignant
            'accessForm' => $form
        ]);
    }

    #[Route('/patientList/access/{id}/delete', name: 'panel_caregiver_access_delete', methods: ['POST'])]
    public function deleteAccess(Request $request, Access $access, EntityManagerInterface $em): Response
    {
        // le soignant ne peut supprimer que ses propres accès
        if ($access->getCaregiver() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete_access' . $access->getId(), $request->getPayload()->getString('_token'))) {
            $em->remove($access);
            $em->flush();
            $this->addFlash('success', 'Patient retiré de la liste');
        }

        return $this->redirectToRoute('panel_caregiver_patient_list');
    }
}
