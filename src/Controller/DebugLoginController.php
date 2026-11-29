<?php

namespace App\Controller;

use App\Repository\CaregiverRepository;
use App\Repository\PatientRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

// connexion rapide pour tester
final class DebugLoginController extends AbstractController
{
    #[Route('/debug/login/patient', name: 'debug_login_patient', env: 'dev')]
    public function loginPatient(PatientRepository $patientRepository, Security $security): Response
    {
        $user = $patientRepository->findOneBy(['email' => 'test2@gmail.com']);
        return $security->login($user, 'form_login', 'main');
    }

    #[Route('/debug/login/caregiver', name: 'debug_login_caregiver', env: 'dev')]
    public function loginCaregiver(CaregiverRepository $caregiverRepository, Security $security): Response
    {
        $user = $caregiverRepository->findOneBy(['email' => 'soignant@gmail.com']);
        return $security->login($user, 'form_login', 'main');
    }
}
