<?php

namespace App\Controller\Panel\Patient;

use App\Entity\Mood;
use App\Form\MoodType;
use App\Repository\MoodRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/panel/patient')]
#[IsGranted('ROLE_PATIENT')]
final class MoodController extends AbstractController
{
    #[Route('/mood/{year}/{month}', name: 'panel_patient_mood', requirements: ['year' => '\d{4}', 'month' => '0?[1-9]|1[0-2]'])]
    public function index(Request $request, MoodRepository $moodRepository, EntityManagerInterface $em, ?int $year = null, ?int $month = null): Response
    {
        //Si le formulaire de navigation est envoyé :
        $monthQuery = $request->query->get('month');
        $yearQuery = $request->query->get('year');
        if ($monthQuery != null && $yearQuery != null) {
            return $this->redirectToRoute('panel_patient_mood', ['year' => $yearQuery, 'month' => $monthQuery]);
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
        $moodsByDay = [];
        foreach ($moods as $mood) {
            $day = (int) $mood->getDay()->format('j');
            $moodsByDay[$day] = $mood;
        }
        /* 
        moodsByDay :  [
        1 => App\Entity\Mood
            -id: 1
            -day: DateTimeImmutable 
            -value: 2
            -comment: "test"
            -patient: App\Entity\Patient 
            ]
        */
        $emptyCells = (int) $askedDate->format('N') - 1;
        $daysInMonth = (int) $askedDate->format('t');

        //Traitement Formulaire
        $mood = new Mood();
        $form = $this->createForm(MoodType::class, $mood);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {

            $existingMood = $moodRepository->findOneByPatientAndDate($this->getUser(), $mood->getDay());

            /** @var \Symfony\Component\Form\SubmitButton $submitButton */
            $submitButton = $form->get('submit');
            /** @var \Symfony\Component\Form\SubmitButton $deleteButton */
            $deleteButton = $form->get('delete');

            if ($submitButton->isClicked()) {
                if (!($existingMood === null)) {
                    $existingMood->setValue($mood->getValue());
                    $existingMood->setComment($mood->getComment());
                    $em->flush();
                    $this->addFlash('success', 'Humeur modifiée');
                } else {
                    $mood->setPatient($this->getUser());
                    $em->persist($mood);
                    $em->flush();
                    $this->addFlash('success', 'Humeur enregistrée');
                }
            } else if ($deleteButton->isClicked() && !($existingMood === null)) {
                $em->remove($existingMood);
                $em->flush();
                $this->addFlash('success', 'Suppression effectuée');
            }
            return $this->redirectToRoute('panel_patient_mood', ['year' => $year, 'month' => $month]);
        } else if ($form->isSubmitted() && !$form->isValid()) {
            foreach ($form->getErrors(true) as $error) {
                $this->addFlash('danger', $error->getMessage());
            }
        }
        return $this->render('panel/patient/mood/index.html.twig', [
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
