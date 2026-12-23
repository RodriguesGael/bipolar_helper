<?php

namespace App\Controller;

use App\Entity\Caregiver;
use App\Form\CaregiverRegistrationType;
use App\Repository\PatientRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;

class CaregiverRegistrationController extends AbstractController
{
    #[Route('/register/caregiver', name: 'register_caregiver')]
    public function register(PatientRepository $patientRepository, Request $request, UserPasswordHasherInterface $userPasswordHasher, Security $security, EntityManagerInterface $entityManager): Response
    {
        $user = new Caregiver();
        $form = $this->createForm(CaregiverRegistrationType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            //verif email déjà utilisé par un patient
            if ($patientRepository->findOneBy(['email' => $user->getEmail()])) {
                $form->get('email')->addError(new FormError('Il existe déjà un compte avec cette adresse mail'));
            } else {
                /** @var string $plainPassword */
                $plainPassword = $form->get('plainPassword')->getData();

                // encode the plain password
                $user->setPassword($userPasswordHasher->hashPassword($user, $plainPassword));
                $user->setRoles(['ROLE_CAREGIVER']);
                $entityManager->persist($user);
                $entityManager->flush();

                // do anything else you need here, like send an email

                return $security->login($user, 'form_login', 'main');
            }
        }

        return $this->render('registration_caregiver/register.html.twig', [
            'registrationForm' => $form,
        ]);
    }
}
