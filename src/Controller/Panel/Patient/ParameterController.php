<?php

namespace App\Controller\Panel\Patient;

use App\Entity\Access;
use App\Entity\Patient;
use App\Form\ChangePasswordType;
use App\Form\DeleteAccountType;
use App\Form\ProfilePatientType;
use App\Repository\AccessRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/patient')]
#[IsGranted('ROLE_PATIENT')]
final class ParameterController extends AbstractController
{
    #[Route('/parameter', name: 'panel_patient_parameter')]
    public function index(AccessRepository $accessRepository, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $em, Request $request): Response
    {
        $user = $this->getUser();
        $pendingAccesses = $accessRepository->findBy(['patient' => $user, 'status' => 'pending']);
        $acceptedAccesses = $accessRepository->findBy(['patient' => $user, 'status' => 'accepted']);
        //Modification nom/prenom
        $profileForm = $this->createForm(ProfilePatientType::class, $user);
        $profileForm->handleRequest($request);
        if ($profileForm->isSubmitted() && $profileForm->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Identité mise à jour');
            return $this->redirectToRoute('panel_patient_parameter');
        }
        //Modification mot de passe
        $changePasswordForm = $this->createForm(ChangePasswordType::class);
        $changePasswordForm->handleRequest($request);
        if ($changePasswordForm->isSubmitted() && $changePasswordForm->isValid()) {
            $plainPassword = $changePasswordForm->get('plainPassword')->getData();
            // encode le nouveau mot de passe
            /** @var Patient $user */ //Evite erreur IDE 
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $em->flush();
            //pour reconnecter le patient aprés modification
            $security->login($user,'form_login','main');
            $this->addFlash('success', 'Mot de passe mis à jour');
            return $this->redirectToRoute('panel_patient_parameter');
        }
        if ($changePasswordForm->isSubmitted() && !$changePasswordForm->isValid()) {
            $this->addFlash('danger', "Le mot de passe n'a pas pu être modifié");
        }

        //Suppression du Compte
        $deleteAccountForm = $this->createForm(DeleteAccountType::class);
        $deleteAccountForm->handleRequest($request);
        if ($deleteAccountForm->isSubmitted() && $deleteAccountForm->isValid()) {
            $em->remove($user);
            $em->flush();
            $security->logout(false);
            $this->addFlash('success', "Compte supprimé, merci d'avoir utilisé notre application");
            return $this->redirectToRoute('home');
        }
        if ($deleteAccountForm->isSubmitted() && !$deleteAccountForm->isValid()) {
            $this->addFlash('danger', 'Mot de passe incorrect');
        }
        return $this->render('panel/patient/parameter/index.html.twig', [
            'profileForm' => $profileForm,
            'pendingAccesses' => $pendingAccesses,
            'acceptedAccesses' => $acceptedAccesses,
            'deleteAccountForm' => $deleteAccountForm,
            'changePasswordForm' => $changePasswordForm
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
