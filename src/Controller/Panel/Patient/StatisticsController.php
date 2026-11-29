<?php

namespace App\Controller\Panel\Patient;

use App\Repository\MoodRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/patient')]
#[IsGranted('ROLE_PATIENT')]

final class StatisticsController extends AbstractController
{
    #[Route('/statistics/{year}/{month}', name: 'panel_patient_statistics', requirements: ['year' => '\d{4}', 'month' => '0?[1-9]|1[0-2]'])]

    public function index(Request $request, ChartBuilderInterface $chartBuilder, MoodRepository $moodRepository, ?int $year = null, ?int $month = null): Response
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
        $previousMonth = $askedDate->modify('-1 month');
        $nextMonth = $askedDate->modify('+1 month');

        $moods = $moodRepository->findByPatientAndMonth($this->getUser(), $askedDate, $nextMonth);
        $valuesByDay = [];
        $moodCounter = [
            '1' => 0,
            '2' => 0,
            '3' => 0,
            '4' => 0,
            '5' => 0,
            '6' => 0,
            '7' => 0,
            '8' => 0,
            '9' => 0,
            '10' => 0,
        ];

        foreach ($moods as $mood) {
            $valuesByDay[(int) $mood->getDay()->format('j')] = $mood->getValue(); //tableau qui associe jour=>valuer humeur pour la lineChart
            $moodCounter[($mood->getValue())]++; //Tableau qui compte le nombre de jour par mood pour la chart Pie
        }

        $daysInMonth = $askedDate->format('t'); //compte du nombre de jour dans le mois
        $labelsForLineChart = [];
        //chaque jour je rajoute le tableau de label
        //et je définie les jours vide du mois a null
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $labelsForLineChart[] = $i;
            if (!array_key_exists($i, $valuesByDay)) {
                $valuesByDay[$i] = null;
            }
        }
        //Trie du tableau par ordre croissant des clé pour qu'il se relie au bon label
        ksort($valuesByDay);
        //lineChart Humeur sur le mois
        $lineChart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $lineChart->setData([
            'labels' => $labelsForLineChart,
            'datasets' => [
                [
                    'label' => 'Humeur',
                    'backgroundColor' => 'rgb(255, 99, 132)',
                    'borderColor' => 'rgb(255, 99, 132)',
                    'data' => array_values($valuesByDay),
                ],
            ],
        ]);

        $lineChart->setOptions([
            'scales' => [
                'y' => [
                    'suggestedMin' => 0,
                    'suggestedMax' => 10,
                ],
            ],

            'spanGaps' => true,
            'maintainAspectRatio' => false,
        ]);



        //PieChart Répartition de l'humeur
        $pieChart = $chartBuilder->createChart(Chart::TYPE_PIE);
        $pieChart->setData([
            'labels' => ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10'],
            'datasets' => [
                [
                    'label' => 'Humeur',
                    'backgroundColor' => [
                        'rgb(232, 92, 80)',
                        'rgb(236, 122, 69)',
                        'rgb(240, 152, 63)',
                        'rgb(242, 179, 60)',
                        'rgb(240, 204, 58)',
                        'rgb(212, 207, 58)',
                        'rgb(173, 201, 64)',
                        'rgb(139, 195, 74)',
                        'rgb(91, 181, 83)',
                        'rgb(51, 160, 90)',
                    ],
                    //Le PieChart relie les donnée au label dans l'ordre qu'ils sont déclaré
                    'data' => array_values($moodCounter),
                ],
            ],
        ]);

        $pieChart->setOptions([
            'hoverOffset' => 4,
            'maintainAspectRatio' => false,
            'borderColor' => '#fff',
            'borderWidth' => 1,
        ]);

        //Si aucune donnée n'est présente, je renvoie noData a true a la vue pour le notifier a l'utilisateur
        $noData = false;
        if (empty($moods)) {
            $noData = true;
        }
        return $this->render('panel/patient/statistics/index.html.twig', [
            'noData' => $noData,
            'pieChart' => $pieChart,
            'lineChart' => $lineChart,
            'askedDate' => $askedDate, // année-mois-01 
            'previousMonth' => $previousMonth, // pour le lien Fleche précédent
            'nextMonth' => $nextMonth, //pour le lien Fleche suivant 
        ]);
    }
}
