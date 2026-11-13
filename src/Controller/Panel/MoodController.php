<?php

namespace App\Controller\Panel;

use App\Entity\Mood;
use App\Entity\Patient;
use App\Form\MoodType;
use App\Repository\MoodRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/* Controller
Le mois et l'année demandés, avec le mois en cours par défaut.
La date du 1er du mois, en DateTimeImmutable.
Le nombre de jours du mois (format t).
Le jour de la semaine du 1er (format N), pour savoir combien de cases vides mettre avant.
Le tableau des jours (de 1 à n), initialisé à null.
Les moods récupérés, placés à la case de leur jour.
Le mois précédent et le mois suivant, pour les flèches.
L'envoi à la vue : le tableau des jours, le nombre de cases vides, le mois et l'année affichés, et les liens précédent / suivant.

Route
Des paramètres mois et année dans l'URL (par exemple /panel/mood/{year}/{month}), facultatifs. #}
 */

#[Route('/panel')]
final class MoodController extends AbstractController
{
    #[Route('/mood/{year}/{month}', name: 'panel_mood', requirements: ['year' => '\d{4}', 'month' => '0?[1-9]|1[0-2]'])]
    public function index(Request $request, MoodRepository $moodRepository, EntityManagerInterface $em, ?int $year = null, ?int $month = null): Response
    {
        //Donnée pour la vue 
        $actualDate = new \DateTimeImmutable();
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
        $moodsByDay = [];
        foreach ($moods as $mood) {
            $day = (int) $mood->getDay()->format('j');
            $moodsByDay[$day] = $mood;
        }
        $emptyCells = (int) $askedDate->format('N') - 1;
        $daysInMonth = (int) $askedDate->format('t');

        //Traitement Formulaire
        $mood = new Mood();
        $form = $this->createForm(MoodType::class, $mood);
        $form->handleRequest($request);
        if ($form->isSubmitted() && $form->isValid()) {
            $mood->setPatient($this->getUser());
            $em->persist($mood);
            $em->flush();
            return $this->redirectToRoute('panel_mood');
        }

        $cardContent = "Journée calme, du code tout l'après-midi. Fatigué mais content de sa journée."; //donnée placeholder

        return $this->render('panel/mood/index.html.twig', [
            'cardContent' => $cardContent, // donnée placeholder
            'moodForm' => $form, //modale pour remplir les moods
            'askedDate' => $askedDate, // année-mois-01 
            'previousMonth' => $previousMonth, // pour le lien Fleche précédent
            'nextMonth' => $nextMonth, //pour le lien Fleche suivant 
            'emptyCells' => $emptyCells, //Génerer les cellules vide avant le début du mois
            'moodsByDay' => $moodsByDay, //itérer sur une liste pour mettre la bonne class sur les moods
            'daysInMonth' => $daysInMonth, //pour itérer un nombre correct de fois

        ]);
    }
}
