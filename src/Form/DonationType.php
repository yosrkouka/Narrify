<?php

namespace App\Form;

use App\Entity\Donation;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;

class DonationType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('typeDon', ChoiceType::class, [
                'choices' => [
                    'Monétaire' => 'Monétaire',
                    'Matériel' => 'Matériel',
                    'Autre' => 'Autre'
                ],
                'expanded' => true,  // Ceci transforme le select en radio buttons
                'multiple' => false, // false car on ne veut qu'un seul choix
                'label' => 'Type de don'
            ])
            ->add('montant', NumberType::class, [
                'scale' => 2,
                'attr' => [
                    'step' => '0.01',
                    'min' => '0'
                ]
            ])
            ->add('message', TextareaType::class, [
                'required' => false
            ])
            ->add('dateDon', DateTimeType::class, [
                'widget' => 'single_text'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Donation::class,
        ]);
    }
}