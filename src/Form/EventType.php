<?php

namespace App\Form;

use App\Entity\Event;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Component\Form\Extension\Core\Type\IntegerType;
use Symfony\Component\Form\Extension\Core\Type\NumberType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;

class EventType extends AbstractType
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
                'expanded' => true,  // Ceci transforme le select en radio buttons
                'multiple' => false, // false car on ne veut qu'un seul choix
                'label' => 'Type d\'événement'
            ])
            ->add('description')
            ->add('date')
            ->add('lieu')
            ->add('nbrParticipant', IntegerType::class)
            ->add('collectObjectif', NumberType::class, [
                'scale' => 2,
                'html5' => true,
                'attr' => [
                    'step' => '0.01'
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
