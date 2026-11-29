<?php

namespace App\Form;

use App\Entity\Access;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class AccessFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            // pas dans Access, sert a retrouver le patient dans le controller
            ->add('email', EmailType::class, [
                'mapped' => false,
                'label' => 'Email du patient',
            ])
            ->add('submit', SubmitType::class, ['label' => 'Envoyer la demande'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Access::class,
        ]);
    }
}
