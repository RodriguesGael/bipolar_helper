<?php

namespace App\Controller\Panel;

use App\Entity\Mood;
use App\Repository\MoodRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

#[Route('/panel')]

final class StatisticsController extends AbstractController
{
    #[Route('/statistics/{year}/{month}', name: 'panel_statistics', requirements: ['year' => '\d{4}', 'month' => '0?[1-9]|1[0-2]'])]

    public function index(Request $request, ChartBuilderInterface $chartBuilder, MoodRepository $moodRepository, ?int $year = null, ?int $month = null): Response
    {
        //Si le formulaire pour allez a une date précise est envoyé :
        $monthQuery = $request->query->get('month');
        $yearQuery = $request->query->get('year');
        if ($monthQuery != null && $yearQuery != null) {
            return $this->redirectToRoute('panel_statistics', ['year' => $yearQuery, 'month' => $monthQuery]);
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
            $valuesByDay[(int) $mood->getDay()->format('j')] = $mood->getValue();
            $moodCounter[($mood->getValue())]++; //Tableau du nombre de jour par mood pour la chart Pie
        }

        /* 
        valuesByDay :  [
        1 => 5
            ]
        */
        /* need :
taille max du graph
 */
        $daysInMonth = $askedDate->format('t');
        $labelsForLineChart = [];
        for($i = 1; $i <= $daysInMonth;$i++){
            $labelsForLineChart [] = $i;
        }
        
            $lineChart = $chartBuilder->createChart(Chart::TYPE_LINE);
        $lineChart->setData([
            'labels' => $labelsForLineChart,
            'datasets' => [
                [
                    'label' => 'Humeur',
                    'backgroundColor' => 'rgb(255, 99, 132)',
                    'borderColor' => 'rgb(255, 99, 132)',
                    'data' => [0, 4, 5, 2, 2, 3, 4],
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
            'maintainAspectRatio' => false,
        ]);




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

        ]);

        return $this->render('panel/statistics/index.html.twig', [
            'pieChart' => $pieChart,
            'lineChart' => $lineChart,
            'askedDate' => $askedDate, // année-mois-01 
            'previousMonth' => $previousMonth, // pour le lien Fleche précédent
            'nextMonth' => $nextMonth, //pour le lien Fleche suivant 
        ]);
    }
}
