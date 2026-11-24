<?php

namespace App\Form;

use App\Entity\Mood;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\RangeType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MoodType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('day', null, [
                'label' => 'Jour sélectionné',
                'widget' => 'single_text',
                'attr' => [
                    'readonly' => true,
                    'class' => 'bg-body-secondary'
                ],
            ])
            ->add('value', RangeType::class, [
                'label' => 'Valeur humeur (1 à 10)',
                'attr' => [
                    'class' => 'form-range',
                    'min' => '1',
                    'max' => '10',
                    'data-action' => 'input->calendar#showValue',
                ],
            ])
            ->add('comment', TextareaType::class, [
                'label' => 'Commentaire (150 caractères maximum)',
                'required' => false,
                'attr' => [
                    'class' => 'mood-comment',
                    'maxlength' => 150,
                    'data-action'=> "input->calendar#characterLeft",
                ]
            ])
            ->add('submit', SubmitType::class, ['label' => 'Sauvegarder'])
            ->add('delete', SubmitType::class, [
                'label' => 'Supprimer',
                'attr' => ['class' => 'btn-danger'],
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Mood::class,
        ]);
    }
}
