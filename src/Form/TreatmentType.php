<?php

namespace App\Form;

use App\Entity\Treatment;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class TreatmentType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('startDate', DateType::class, [
                'widget' => 'single_text',
                'input' => 'datetime_immutable',
                'label' => 'Date de début du traitement',
            ])
            ->add('medication', TextType::class, [
                'label' => 'Médicament (nom, dosage...)'
            ])
            ->add('intakeTime', TextType::class, [
                'label' => 'Moment de la prise (matin, midi, soir, à 21h...)'
            ])
            ->add('comment', null, [
                'label' => 'Commentaire <span class="small text-secondary">*optionnel</span>',
                // html pour le petit texte gris
                'label_html' => true,
            ])
            // id du traitement a modifier, rempli en JS (vide = création)
            ->add('id', HiddenType::class, [
                'mapped' => false,
            ])
            ->add('submit', SubmitType::class, ['label' => 'Sauvegarder'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Treatment::class,
        ]);
    }
}
