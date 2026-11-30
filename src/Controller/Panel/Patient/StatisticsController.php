<?php

namespace App\Controller\Panel\Patient;

use App\Service\MoodStatistics;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/patient')]
#[IsGranted('ROLE_PATIENT')]

final class StatisticsController extends AbstractController
{
    #[Route('/statistics/{year}/{month}', name: 'panel_patient_statistics', requirements: ['year' => '\d{4}', 'month' => '0?[1-9]|1[0-2]'])]

    public function index(Request $request, MoodStatistics $moodStatistics, ?int $year = null, ?int $month = null): Response
    {
        //Si le formulaire pour allez a une date précise est envoyé :
        $monthQuery = $request->query->get('month');
        $yearQuery = $request->query->get('year');
        if ($monthQuery != null && $yearQuery != null) {
            return $this->redirectToRoute('panel_patient_statistics', ['year' => $yearQuery, 'month' => $monthQuery]);
        }
        //Donnée pour la vue
        $actualDate = new \DateTimeImmutable();
        //Assignation du mois/année par défaut a aujourdhui si slug vide
        if ($year === null) {
            $year = $actualDate->format('Y');
        }
        if ($month === null) {
            $month = $actualDate->format('m');
        }
        $askedDate = new \DateTimeImmutable("$year-$month-01");

        // calcul des charts dans le service, partagé avec le panel soignant
        $charts = $moodStatistics->buildCharts($this->getUser(), $askedDate);

        return $this->render('panel/patient/statistics/index.html.twig', [
            'noData' => $charts['noData'],
            'pieChart' => $charts['pieChart'],
            'lineChart' => $charts['lineChart'],
            'askedDate' => $askedDate, // année-mois-01
            'previousMonth' => $askedDate->modify('-1 month'), // pour le lien Fleche précédent
            'nextMonth' => $askedDate->modify('+1 month'), //pour le lien Fleche suivant
        ]);
    }
}
