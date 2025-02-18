<?php

namespace App\Form;

use App\Entity\Event;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;

class EvenementType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('titre')
            ->add('typeEvenement', ChoiceType::class, [
                'choices' => [
                    'Caritatif' => 'Caritatif',
                    'Sportif' => 'Sportif',
                    'Culturel' => 'Culturel',
                    'Éducatif' => 'Éducatif',
                    'Autre' => 'Autre'
                ],
                'expanded' => true,
                'multiple' => false
            ])
            ->add('description', TextareaType::class)
            ->add('date', DateTimeType::class, [
                'widget' => 'single_text'
            ])
            ->add('lieu')
            ->add('nbrParticipant', NumberType::class)
            ->add('collectObjectif', NumberType::class, [
                'label' => 'Objectif de collecte',
                'required' => false,
                'scale' => 2,
                'attr' => [
                    'step' => '0.01',
                    'min' => '0'
                ]
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Event::class,
        ]);
    }
}