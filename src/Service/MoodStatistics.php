<?php

namespace App\Service;

use App\Entity\Patient;
use App\Repository\MoodRepository;
use Symfony\UX\Chartjs\Builder\ChartBuilderInterface;
use Symfony\UX\Chartjs\Model\Chart;

// construit les charts d'humeur d'un patient pour un mois
// utilisé par le panel patient et le panel soignant
class MoodStatistics
{
    public function __construct(
        private ChartBuilderInterface $chartBuilder,
        private MoodRepository $moodRepository,
    ) {}

    public function buildCharts(Patient $patient, \DateTimeImmutable $askedDate): array
    {
        $nextMonth = $askedDate->modify('+1 month');//encadre la requete au mois actuel (entre le 1er du mois demandé et nextmonth)
        $moods = $this->moodRepository->findByPatientAndMonth($patient, $askedDate, $nextMonth);
        $valuesByDay = [];
        $commentsByDay = [];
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
            $valuesByDay[(int) $mood->getDay()->format('j')] = $mood->getValue(); //tableau qui associe jour=>valeur humeur pour la lineChart
            $commentsByDay[(int) $mood->getDay()->format('j')] = $mood->getComment(); //jour=>commentaire pour le tooltip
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
            if (!array_key_exists($i, $commentsByDay)) {
                $commentsByDay[$i] = null;
            }
        }
        //Trie du tableau par ordre croissant des clé pour qu'il se relie au bon label
        ksort($valuesByDay);
        ksort($commentsByDay);
        //lineChart Humeur sur le mois
        $lineChart = $this->chartBuilder->createChart(Chart::TYPE_LINE);
        $lineChart->setData([
            'labels' => $labelsForLineChart,
            'datasets' => [
                [
                    'label' => 'Humeur',
                    'backgroundColor' => 'rgb(255, 99, 132)',
                    'borderColor' => 'rgb(255, 99, 132)',
                    'data' => array_values($valuesByDay),
                    // clé perso, ignorée par chartjs, lue dans statistics_controller.js
                    'comments' => array_values($commentsByDay),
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
        $pieChart = $this->chartBuilder->createChart(Chart::TYPE_PIE);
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

        return [
            //Si aucune donnée n'est présente, noData a true pour le notifier a l'utilisateur
            'noData' => empty($moods),
            'lineChart' => $lineChart,
            'pieChart' => $pieChart,
        ];
    }
}
