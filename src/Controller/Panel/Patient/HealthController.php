<?php

namespace App\Controller\Panel\Patient;

use App\Entity\Contact;
use App\Entity\Treatment;
use App\Form\ContactType;
use App\Form\TreatmentType;
use App\Repository\ContactRepository;
use App\Repository\TreatmentRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/patient')]
#[IsGranted('ROLE_PATIENT')]

final class HealthController extends AbstractController
{
    #[Route('/health', name: 'panel_patient_health')]
    public function index(Request $request, EntityManagerInterface $em, TreatmentRepository $treatmentRepository, ContactRepository $contactRepository): Response
    {
        //Traitement
        $treatment = new Treatment();
        $treatmentForm = $this->createForm(TreatmentType::class, $treatment);
        $treatmentForm->handleRequest($request);

        $treatments = $treatmentRepository->findByPatient($this->getUser());
        if ($treatmentForm->isSubmitted() && $treatmentForm->isValid()) {
            if ($treatmentForm->get('id')->getData() != null) {
                $existingTreatment = $treatmentRepository->findOneByIdAndPatient($treatmentForm->get('id')->getData(), $this->getUser());
            } else {
                $existingTreatment = null;
            }
            if ($existingTreatment != null) {
                $existingTreatment->setStartDate($treatment->getStartDate());
                $existingTreatment->setMedication($treatment->getMedication());
                $existingTreatment->setIntakeTime($treatment->getIntakeTime());
                $existingTreatment->setComment($treatment->getComment());
                $em->flush();
                $this->addFlash('success', 'Traitement modifié');
            } else {
                $treatment->setPatient($this->getUser());
                $em->persist($treatment);
                $em->flush();
                $this->addFlash('success', 'Traitement enregistré');
            }
            return $this->redirectToRoute('panel_patient_health');
        } else if ($treatmentForm->isSubmitted() && !$treatmentForm->isValid()) {
            foreach ($treatmentForm->getErrors(true) as $error) {
                $this->addFlash('danger', $error->getMessage());
            }
        }

        //Contact
        $contact = new Contact();
        $contactForm = $this->createForm(ContactType::class, $contact);
        $contactForm->handleRequest($request);

        $contacts = $contactRepository->findByPatient($this->getUser());
        if ($contactForm->isSubmitted() && $contactForm->isValid()) {
            if ($contactForm->get('id')->getData() != null) {
                $existingContact = $contactRepository->findOneByIdAndPatient($contactForm->get('id')->getData(), $this->getUser());
            } else {
                $existingContact = null;
            }
            if ($existingContact != null) {
                $existingContact->setLastname($contact->getLastname());
                $existingContact->setSpeciality($contact->getSpeciality());
                $existingContact->setEmail($contact->getEmail());
                $existingContact->setPhone($contact->getPhone());
                $em->flush();
                $this->addFlash('success', 'Contact modifié');
            } else {
                $contact->setPatient($this->getUser());
                $em->persist($contact);
                $em->flush();
                $this->addFlash('success', 'Contact enregistré');
            }
            return $this->redirectToRoute('panel_patient_health');
        } else if ($contactForm->isSubmitted() && !$contactForm->isValid()) {
            foreach ($contactForm->getErrors(true) as $error) {
                $this->addFlash('danger', $error->getMessage());
            }
        }


        return $this->render('panel/patient/health/index.html.twig', [
            'treatmentForm' => $treatmentForm,
            'treatments' => $treatments,
            'contactForm' => $contactForm,
            'contacts' => $contacts
        ]);
    }

    //Suppression d'un traitement depuis la modale de confirmation
    #[Route('/health/treatment/{id}/delete', name: 'panel_patient_treatment_delete', methods: ['POST'])]
    public function deleteTreatment(Request $request, Treatment $treatment, EntityManagerInterface $em): Response
    {
        //le traitement doit appartenir au patient connecté
        if ($treatment->getPatient() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete_treatment', $request->getPayload()->getString('_token'))) {
            $em->remove($treatment);
            $em->flush();
            $this->addFlash('success', 'Traitement supprimé');
        }

        return $this->redirectToRoute('panel_patient_health');
    }

    //Suppression d'un Contact depuis la modale de confirmation
    #[Route('/health/contact/{id}/delete', name: 'panel_patient_contact_delete', methods: ['POST'])]
    public function deleteContact(Request $request, Contact $contact, EntityManagerInterface $em): Response
    {
        //le traitement doit appartenir au patient connecté
        if ($contact->getPatient() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($this->isCsrfTokenValid('delete_contact', $request->getPayload()->getString('_token'))) {
            $em->remove($contact);
            $em->flush();
            $this->addFlash('success', 'Contact supprimé');
        }

        return $this->redirectToRoute('panel_patient_health');
    }
}
