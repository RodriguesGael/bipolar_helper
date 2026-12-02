<?php

namespace App\Controller\Panel\Caregiver;

use App\Entity\Caregiver;
use App\Form\ChangePasswordType;
use App\Form\DeleteAccountType;
use App\Form\ProfileCaregiverType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/caregiver')]
#[IsGranted('ROLE_CAREGIVER')]
final class ParameterController extends AbstractController
{
    #[Route('/parameter', name: 'panel_caregiver_parameter')]
    public function index(UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $em, Request $request): Response
    {
        /** @var Caregiver $user */ //Evite erreur IDE
        $user = $this->getUser();

        //Modification identité
        $profileForm = $this->createForm(ProfileCaregiverType::class, $user);
        $profileForm->handleRequest($request);
        if ($profileForm->isSubmitted() && $profileForm->isValid()) {
            $em->flush();
            $this->addFlash('success', 'Identité mise à jour');
            return $this->redirectToRoute('panel_caregiver_parameter');
        }

        //Modification mot de passe
        $changePasswordForm = $this->createForm(ChangePasswordType::class);
        $changePasswordForm->handleRequest($request);
        if ($changePasswordForm->isSubmitted() && $changePasswordForm->isValid()) {
            $plainPassword = $changePasswordForm->get('plainPassword')->getData();
            // encode le nouveau mot de passe
            $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
            $em->flush();
            //pour reconnecter le soignant aprés modification
            $security->login($user, 'form_login', 'main');
            $this->addFlash('success', 'Mot de passe mis à jour');
            return $this->redirectToRoute('panel_caregiver_parameter');
        }
        if ($changePasswordForm->isSubmitted() && !$changePasswordForm->isValid()) {
            $this->addFlash('danger', "Le mot de passe n'a pas pu être modifié");
        }

        //Suppression du compte, les accés partent avec (orphanRemoval)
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

        return $this->render('panel/caregiver/parameter/index.html.twig', [
            'profileForm' => $profileForm,
            'changePasswordForm' => $changePasswordForm,
            'deleteAccountForm' => $deleteAccountForm,
        ]);
    }
}
