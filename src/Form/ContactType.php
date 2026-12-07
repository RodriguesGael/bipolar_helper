<?php

namespace App\Form;

use App\Entity\Contact;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class ContactType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lastname', TextType::class, [
                'label' => 'Nom'
            ])
            ->add('speciality', TextType::class, [
                'label' => 'Spécialité'
            ])
            ->add('email', null, [
                'label' => 'Adresse Mail <span class="small text-secondary">*optionnel</span>',
                // html pour le petit texte gris
                'label_html' => true,
            ])
            ->add('phone', null, [
                'label' => 'Numéro de téléphone <span class="small text-secondary">*optionnel</span>',
                'label_html' => true,
            ])
            // id du contact a modifier, rempli en JS (vide = création)
            ->add('id', HiddenType::class, [
                'mapped' => false,
            ])
            ->add('submit', SubmitType::class, ['label' => 'Sauvegarder'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Contact::class,
        ]);
    }
}
