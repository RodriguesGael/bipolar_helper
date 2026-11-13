<?php

namespace App\Form;

use App\Entity\Mood;
use App\Entity\Patient;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MoodType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('day', null, [
                'widget' => 'single_text',
                'attr' => [
                    'readonly' => true,
                    'class' => 'bg-body-secondary'
                ],
            ])
            ->add('value')
            ->add('comment')
            /* ->add('patient', EntityType::class, [
                'class' => Patient::class,
                'choice_label' => 'id',
            ]) */
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Mood::class,
        ]);
    }
}
