<?php

namespace App\Controller\Panel\Caregiver;

use App\Entity\Patient;
use App\Repository\AccessRepository;
use App\Service\MoodStatistics;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/caregiver')]
#[IsGranted('ROLE_CAREGIVER')]
final class StatisticsController extends AbstractController
{
    #[Route('/patient/{id}/statistics/{year}/{month}', name: 'panel_caregiver_statistics', requirements: ['id' => '\d+', 'year' => '\d{4}', 'month' => '0?[1-9]|1[0-2]'])]
    public function index(Request $request, Patient $patient, AccessRepository $accessRepository, MoodStatistics $moodStatistics, ?int $year = null, ?int $month = null): Response
    {
        // le soignant doit avoir un accès accepté pour ce patient
        $access = $accessRepository->findOneBy([
            'patient' => $patient,
            'caregiver' => $this->getUser(),
            'status' => 'accepted',
        ]);
        if (!$access) {
            throw $this->createAccessDeniedException();
        }

        //Si le formulaire pour allez a une date précise est envoyé :
        $monthQuery = $request->query->get('month');
        $yearQuery = $request->query->get('year');
        if ($monthQuery != null && $yearQuery != null) {
            return $this->redirectToRoute('panel_caregiver_statistics', ['id' => $patient->getId(), 'year' => $yearQuery, 'month' => $monthQuery]);
        }

        //mois/année par défaut a aujourdhui si slug vide
        $actualDate = new \DateTimeImmutable();
        if ($year === null) {
            $year = $actualDate->format('Y');
        }
        if ($month === null) {
            $month = $actualDate->format('m');
        }
        $askedDate = new \DateTimeImmutable("$year-$month-01");

        $charts = $moodStatistics->buildCharts($patient, $askedDate);

        return $this->render('panel/caregiver/statistics/index.html.twig', [
            'patient' => $patient,
            'noData' => $charts['noData'],
            'pieChart' => $charts['pieChart'],
            'lineChart' => $charts['lineChart'],
            'askedDate' => $askedDate,
            'previousMonth' => $askedDate->modify('-1 month'),
            'nextMonth' => $askedDate->modify('+1 month'),
        ]);
    }
}
